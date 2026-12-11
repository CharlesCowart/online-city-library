-- =====================================================================
-- Library database - MariaDB DDL (10.2+; CHECK constraints need 10.2.1+)
-- Derived from the EER diagram (Borrw_Trans renamed to Borrow_Trans)
-- =====================================================================

DROP DATABASE IF EXISTS library;
CREATE DATABASE library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library;

-- ---------------------------------------------------------------------
-- USER  (table is called Users to avoid clashing with the USER keyword)
-- Password holds a hash, never plain text.
-- ---------------------------------------------------------------------
CREATE TABLE Users (
    UserID    VARCHAR(30)  NOT NULL,
    Password  VARCHAR(255) NOT NULL,
    FirstName VARCHAR(30) NOT NULL,
    LastName VARCHAR(30) NOT NULL,
    Is_Admin  BOOLEAN      NOT NULL DEFAULT FALSE,
    PRIMARY KEY (UserID)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- PUBLISHER
-- ---------------------------------------------------------------------
CREATE TABLE Publisher (
    PubID  INT          NOT NULL AUTO_INCREMENT,
    PName  VARCHAR(100) NOT NULL,
    PRIMARY KEY (PubID),
    UNIQUE KEY uq_publisher_name (PName)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- DOCUMENT (superclass of Book / Journal)
-- Publishes (M:1): PubID NOT NULL = total participation of Document.
-- ---------------------------------------------------------------------
CREATE TABLE Document (
    DocID  INT          NOT NULL AUTO_INCREMENT,
    Title  VARCHAR(200) NOT NULL,
    PubID  INT          NOT NULL,
    PRIMARY KEY (DocID),
    KEY idx_document_pub (PubID),
    CONSTRAINT fk_document_publisher FOREIGN KEY (PubID)
        REFERENCES Publisher (PubID)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- BOOK and JOURNAL (disjoint specialization of Document)
-- ---------------------------------------------------------------------
CREATE TABLE Book (
    DocID  INT      NOT NULL,
    ISBN   CHAR(13) NOT NULL,
    PRIMARY KEY (DocID),
    UNIQUE KEY uq_book_isbn (ISBN),
    CONSTRAINT fk_book_document FOREIGN KEY (DocID)
        REFERENCES Document (DocID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE Journal (
    DocID   INT         NOT NULL,
    JID     VARCHAR(20) NOT NULL,
    Volume  VARCHAR(20) NOT NULL,
    PRIMARY KEY (DocID),
    UNIQUE KEY uq_journal_jid (JID),
    CONSTRAINT fk_journal_document FOREIGN KEY (DocID)
        REFERENCES Document (DocID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- COPY (weak entity, identified through Doc_copy)
-- ---------------------------------------------------------------------
CREATE TABLE Copy (
    DocID   INT NOT NULL,
    CopyID  INT NOT NULL,
    PRIMARY KEY (DocID, CopyID),
    CONSTRAINT fk_copy_document FOREIGN KEY (DocID)
        REFERENCES Document (DocID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- BORROW_TRANS  (Borrows: User 1:N Borrow_Trans,
--                Borrowed: Copy 1:N Borrow_Trans)
-- Fine is a derived attribute -> see view v_Borrow_Trans_Fine below.
-- ReturnDate NULL = copy still out.
-- ---------------------------------------------------------------------
CREATE TABLE Borrow_Trans (
    TransID     INT         NOT NULL AUTO_INCREMENT,
    BorrowDate  DATE        NOT NULL,
    DueDate     DATE        NOT NULL,
    ReturnDate  DATE        NULL,
    UserID      VARCHAR(30) NOT NULL,
    DocID       INT         NOT NULL,
    CopyID      INT         NOT NULL,
    PRIMARY KEY (TransID),
    KEY idx_bt_user (UserID),
    KEY idx_bt_copy (DocID, CopyID),
    CONSTRAINT chk_bt_due    CHECK (DueDate >= BorrowDate),
    CONSTRAINT chk_bt_return CHECK (ReturnDate IS NULL OR ReturnDate >= BorrowDate),
    CONSTRAINT fk_bt_user FOREIGN KEY (UserID)
        REFERENCES Users (UserID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_bt_copy FOREIGN KEY (DocID, CopyID)
        REFERENCES Copy (DocID, CopyID)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- CONTRIBUTOR (superclass) -> AUTHOR / EDITOR (OVERLAPPING specialization:
-- a contributor may be an author, an editor, or both)
-- ---------------------------------------------------------------------
CREATE TABLE Contributor (
    ContributorID  INT         NOT NULL AUTO_INCREMENT,
    FName          VARCHAR(50) NOT NULL,
    LName          VARCHAR(50) NOT NULL,
    PRIMARY KEY (ContributorID)
) ENGINE=InnoDB;

CREATE TABLE Author (
    ContributorID  INT NOT NULL,
    AuthorID       INT NOT NULL,
    PRIMARY KEY (ContributorID),
    UNIQUE KEY uq_author_id (AuthorID),
    CONSTRAINT fk_author_contributor FOREIGN KEY (ContributorID)
        REFERENCES Contributor (ContributorID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE Editor (
    ContributorID  INT NOT NULL,
    EditorID       INT NOT NULL,
    PRIMARY KEY (ContributorID),
    UNIQUE KEY uq_editor_id (EditorID),
    CONSTRAINT fk_editor_contributor FOREIGN KEY (ContributorID)
        REFERENCES Contributor (ContributorID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- WRITES (Author M:N Book)  and  EDITS (Editor M:N Journal)
-- ---------------------------------------------------------------------
CREATE TABLE Writes (
    AuthorID  INT NOT NULL,
    DocID     INT NOT NULL,
    PRIMARY KEY (AuthorID, DocID),
    KEY idx_writes_doc (DocID),
    CONSTRAINT fk_writes_author FOREIGN KEY (AuthorID)
        REFERENCES Author (AuthorID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_writes_book FOREIGN KEY (DocID)
        REFERENCES Book (DocID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE Edits (
    EditorID  INT NOT NULL,
    DocID     INT NOT NULL,
    PRIMARY KEY (EditorID, DocID),
    KEY idx_edits_doc (DocID),
    CONSTRAINT fk_edits_editor FOREIGN KEY (EditorID)
        REFERENCES Editor (EditorID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_edits_journal FOREIGN KEY (DocID)
        REFERENCES Journal (DocID)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- DERIVED ATTRIBUTE: Fine
-- Business rule (adjust as needed): 0.50 per day overdue. If the copy
-- has not been returned, days are counted up to today.
-- ---------------------------------------------------------------------
CREATE VIEW v_Borrow_Trans_Fine AS
SELECT  t.*,
        GREATEST(DATEDIFF(COALESCE(t.ReturnDate, CURDATE()), t.DueDate), 0) AS DaysOverdue,
        GREATEST(DATEDIFF(COALESCE(t.ReturnDate, CURDATE()), t.DueDate), 0) * 0.50 AS Fine
FROM    Borrow_Trans t;

-- ---------------------------------------------------------------------
-- TRIGGERS: enforce the disjoint ("d") Document specialization
-- (a document is a Book OR a Journal). Contributor is overlapping, so no
-- trigger is needed: the same ContributorID may appear in Author and Editor.
-- ---------------------------------------------------------------------
DELIMITER $$

CREATE TRIGGER trg_book_disjoint BEFORE INSERT ON Book
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM Journal WHERE DocID = NEW.DocID) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Document is already a Journal; it cannot also be a Book';
    END IF;
END$$

CREATE TRIGGER trg_journal_disjoint BEFORE INSERT ON Journal
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM Book WHERE DocID = NEW.DocID) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Document is already a Book; it cannot also be a Journal';
    END IF;
END$$

DELIMITER ;

-- NOTE: Total participation rules that cannot be declared in plain SQL
-- (every Document must be a Book or Journal, every Contributor an Author
-- and/or Editor, every Book needs >= 1 Author, every Journal >= 1 Editor,
-- every Document needs >= 1 Copy) should be enforced in the application
-- or inside transactions.

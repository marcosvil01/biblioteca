-- Seed data para la biblioteca
CREATE TABLE IF NOT EXISTS books (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL,
  author TEXT,
  year INTEGER,
  genre TEXT,
  cover_url TEXT
);

-- Seed sin placeholder: las portadas se obtienen después y se guardan en data/covers
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'La chica del tren', 'Paula Hawkins', 2015, 'Misterio', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'La chica del tren' AND author = 'Paula Hawkins' AND year = 2015);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'El silencio de la ciudad blanca', 'Eva García Sáenz', 2016, 'Novela negra', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'El silencio de la ciudad blanca' AND author = 'Eva García Sáenz' AND year = 2016);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'El nombre del viento', 'Patrick Rothfuss', 2007, 'Fantasía', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'El nombre del viento' AND author = 'Patrick Rothfuss' AND year = 2007);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'Dune', 'Frank Herbert', 1965, 'Ciencia ficción', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Dune' AND author = 'Frank Herbert' AND year = 1965);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT '1984', 'George Orwell', 1949, 'Ciencia ficción', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = '1984' AND author = 'George Orwell' AND year = 1949);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'Cien años de soledad', 'Gabriel García Márquez', 1967, 'Ficción', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Cien años de soledad' AND author = 'Gabriel García Márquez' AND year = 1967);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'El código Da Vinci', 'Dan Brown', 2003, 'Misterio', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'El código Da Vinci' AND author = 'Dan Brown' AND year = 2003);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'La sombra del viento', 'Carlos Ruiz Zafón', 2001, 'Ficción', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'La sombra del viento' AND author = 'Carlos Ruiz Zafón' AND year = 2001);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'El hobbit', 'J.R.R. Tolkien', 1937, 'Fantasía', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'El hobbit' AND author = 'J.R.R. Tolkien' AND year = 1937);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'El psicoanalista', 'John Katzenbach', 2002, 'Novela negra', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'El psicoanalista' AND author = 'John Katzenbach' AND year = 2002);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'Los pilares de la Tierra', 'Ken Follett', 1989, 'Ficción histórica', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Los pilares de la Tierra' AND author = 'Ken Follett' AND year = 1989);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'La vuelta al mundo en 80 días', 'Jules Verne', 1873, 'Aventura', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'La vuelta al mundo en 80 días' AND author = 'Jules Verne' AND year = 1873);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'Drácula', 'Bram Stoker', 1897, 'Horror', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Drácula' AND author = 'Bram Stoker' AND year = 1897);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'Matar a un ruiseñor', 'Harper Lee', 1960, 'Ficción', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Matar a un ruiseñor' AND author = 'Harper Lee' AND year = 1960);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'El principito', 'Antoine de Saint-Exupéry', 1943, 'Infantil', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'El principito' AND author = 'Antoine de Saint-Exupéry' AND year = 1943);

-- Más datos adicionales
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'Neuromante', 'William Gibson', 1984, 'Ciencia ficción', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Neuromante' AND author = 'William Gibson' AND year = 1984);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'La carretera', 'Cormac McCarthy', 2006, 'Ficción', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'La carretera' AND author = 'Cormac McCarthy' AND year = 2006);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'El cuento de la criada', 'Margaret Atwood', 1985, 'Ciencia ficción', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'El cuento de la criada' AND author = 'Margaret Atwood' AND year = 1985);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'La reina del sur', 'Arturo Pérez-Reverte', 2002, 'Novela negra', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'La reina del sur' AND author = 'Arturo Pérez-Reverte' AND year = 2002);
INSERT INTO books (title, author, year, genre, cover_url)
SELECT 'Sapiens', 'Yuval Noah Harari', 2011, 'No ficción', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE title = 'Sapiens' AND author = 'Yuval Noah Harari' AND year = 2011);


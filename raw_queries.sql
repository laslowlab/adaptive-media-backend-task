-- Visszaadja azon könyvek listáját, melyeknek az ára meghaladja az átlagos árat.
SELECT
    books.id, books.title, books.release_date, books.price_huf,
    categories.name as category,
    authors.name as author
FROM books
         LEFT JOIN categories ON books.category_id = categories.id
         LEFT JOIN authors ON books.author_id = authors.id
WHERE books.price_huf > (
    SELECT AVG(b.price_huf)
    FROM books AS b
);


-- átlagár
SELECT AVG(price_huf) 'average price' FROM books;



-- Visszaadja a három legnépszerűbb kategória nevét és azok átlagos árait.
SELECT
    name,
    (SELECT COUNT(*)
     FROM books
     WHERE categories.id = books.category_id) AS count,
    (SELECT AVG(price_huf)
     FROM books
     WHERE categories.id = books.category_id) AS average_price
FROM categories
ORDER BY count DESC
LIMIT 3;


-- Visszaadja a három legdrágább Fantasy és a három legdrágább Science Fiction
-- kategóriájú könyvet. A megoldásnál érdemes egyetlen lekérdezést használni.
SELECT books.id, books.title, books.price_huf, books.release_date,
       authors.name as author,
       categories.name as category
FROM books
         LEFT JOIN authors ON books.author_id = authors.id
         LEFT JOIN categories ON books.category_id = categories.id
WHERE books.id IN (
    SELECT id
    FROM (
             SELECT books.id,
                    ROW_NUMBER() OVER (PARTITION BY books.category_id ORDER BY books.price_huf DESC) as rn
             FROM books
                      INNER JOIN categories ON books.category_id = categories.id
             WHERE categories.name IN ('Fantasy', 'Science Fiction (Sci-Fi)')
         ) as ranked_books
    WHERE rn <= 3
);

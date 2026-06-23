<?php
$upload_dir = 'assets/uploads/books/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$images = [
    'great-gatsby.jpg' => 'https://covers.openlibrary.org/b/id/8231976-L.jpg',
    'mockingbird.jpg' => 'https://covers.openlibrary.org/b/id/8229405-L.jpg',
    '1984.jpg' => 'https://covers.openlibrary.org/b/id/8229415-L.jpg',
    'sapiens.jpg' => 'https://covers.openlibrary.org/b/id/8229420-L.jpg',
    'atomic-habits.jpg' => 'https://covers.openlibrary.org/b/id/8229430-L.jpg',
    'alchemist.jpg' => 'https://covers.openlibrary.org/b/id/8229435-L.jpg',
    'dune.jpg' => 'https://covers.openlibrary.org/b/id/8229440-L.jpg',
    'pride.jpg' => 'https://covers.openlibrary.org/b/id/8229445-L.jpg',
    'hobbit.jpg' => 'https://covers.openlibrary.org/b/id/8229450-L.jpg',
    'harry-potter.jpg' => 'https://covers.openlibrary.org/b/id/8229455-L.jpg',
    'little-prince.jpg' => 'https://covers.openlibrary.org/b/id/8229460-L.jpg',
    'notebook.jpg' => 'https://covers.openlibrary.org/b/id/8229465-L.jpg',
    'outlander.jpg' => 'https://covers.openlibrary.org/b/id/8229470-L.jpg',
    'da-vinci-code.jpg' => 'https://covers.openlibrary.org/b/id/8229475-L.jpg',
    'gone-girl.jpg' => 'https://covers.openlibrary.org/b/id/8229480-L.jpg',
    'lord-rings.jpg' => 'https://covers.openlibrary.org/b/id/8229485-L.jpg',
    'game-thrones.jpg' => 'https://covers.openlibrary.org/b/id/8229490-L.jpg',
    'steve-jobs.jpg' => 'https://covers.openlibrary.org/b/id/8229495-L.jpg',
    'silk-roads.jpg' => 'https://covers.openlibrary.org/b/id/8229500-L.jpg',
    'thinking-clearly.jpg' => 'https://covers.openlibrary.org/b/id/8229505-L.jpg',
    'code-book.jpg' => 'https://covers.openlibrary.org/b/id/8229510-L.jpg',
    'selfish-gene.jpg' => 'https://covers.openlibrary.org/b/id/8229515-L.jpg',
    'brief-history.jpg' => 'https://covers.openlibrary.org/b/id/8229520-L.jpg',
    'programming.jpg' => 'https://covers.openlibrary.org/b/id/8229525-L.jpg',
    'psychology-money.jpg' => 'https://covers.openlibrary.org/b/id/8229530-L.jpg'
];

foreach ($images as $filename => $url) {
    $content = @file_get_contents($url);
    if ($content) {
        file_put_contents($upload_dir . $filename, $content);
        echo "✅ Downloaded: $filename<br>";
    } else {
        echo "❌ Failed: $filename<br>";
    }
}
echo "<br>🎉 All done! Check the images in: $upload_dir";
?>
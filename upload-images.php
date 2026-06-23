<?php
// Super Fast Book Image Uploader
// Just run this file and all images will download automatically!

// Create folder if not exists
$upload_dir = 'assets/uploads/books/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
    echo "📁 Created folder: $upload_dir<br>";
}

// List of book images with their URLs
$images = [
    // Fiction Books
    'great-gatsby.jpg' => 'https://covers.openlibrary.org/b/id/8231976-L.jpg',
    'mockingbird.jpg' => 'https://covers.openlibrary.org/b/id/8229405-L.jpg',
    '1984.jpg' => 'https://covers.openlibrary.org/b/id/8229415-L.jpg',
    'pride.jpg' => 'https://covers.openlibrary.org/b/id/8229445-L.jpg',
    'alchemist.jpg' => 'https://covers.openlibrary.org/b/id/8229435-L.jpg',
    
    // Non-Fiction
    'sapiens.jpg' => 'https://covers.openlibrary.org/b/id/8229420-L.jpg',
    'atomic-habits.jpg' => 'https://covers.openlibrary.org/b/id/8229430-L.jpg',
    'think-grow-rich.jpg' => 'https://covers.openlibrary.org/b/id/8229540-L.jpg',
    'psychology-money.jpg' => 'https://covers.openlibrary.org/b/id/8229530-L.jpg',
    'thinking-clearly.jpg' => 'https://covers.openlibrary.org/b/id/8229505-L.jpg',
    
    // Science
    'programming.jpg' => 'https://covers.openlibrary.org/b/id/8229525-L.jpg',
    'dune.jpg' => 'https://covers.openlibrary.org/b/id/8229440-L.jpg',
    'brief-history.jpg' => 'https://covers.openlibrary.org/b/id/8229520-L.jpg',
    'code-book.jpg' => 'https://covers.openlibrary.org/b/id/8229510-L.jpg',
    'selfish-gene.jpg' => 'https://covers.openlibrary.org/b/id/8229515-L.jpg',
    
    // History
    'anne-frank.jpg' => 'https://covers.openlibrary.org/b/id/8229550-L.jpg',
    'art-of-war.jpg' => 'https://covers.openlibrary.org/b/id/8229555-L.jpg',
    'guns-germs.jpg' => 'https://covers.openlibrary.org/b/id/8229560-L.jpg',
    'ancient-egypt.jpg' => 'https://covers.openlibrary.org/b/id/8229565-L.jpg',
    'silk-roads.jpg' => 'https://covers.openlibrary.org/b/id/8229500-L.jpg',
    
    // Children
    'hobbit.jpg' => 'https://covers.openlibrary.org/b/id/8229450-L.jpg',
    'harry-potter.jpg' => 'https://covers.openlibrary.org/b/id/8229455-L.jpg',
    'little-prince.jpg' => 'https://covers.openlibrary.org/b/id/8229460-L.jpg',
    'charlottes-web.jpg' => 'https://covers.openlibrary.org/b/id/8229570-L.jpg',
    'giving-tree.jpg' => 'https://covers.openlibrary.org/b/id/8229575-L.jpg',
    
    // Romance
    'notebook.jpg' => 'https://covers.openlibrary.org/b/id/8229465-L.jpg',
    'outlander.jpg' => 'https://covers.openlibrary.org/b/id/8229470-L.jpg',
    'fault-stars.jpg' => 'https://covers.openlibrary.org/b/id/8229580-L.jpg',
    'me-before-you.jpg' => 'https://covers.openlibrary.org/b/id/8229585-L.jpg',
    
    // Thriller
    'da-vinci-code.jpg' => 'https://covers.openlibrary.org/b/id/8229475-L.jpg',
    'gone-girl.jpg' => 'https://covers.openlibrary.org/b/id/8229480-L.jpg',
    'dragon-tattoo.jpg' => 'https://covers.openlibrary.org/b/id/8229590-L.jpg',
    'silence-lambs.jpg' => 'https://covers.openlibrary.org/b/id/8229595-L.jpg',
    'the-shining.jpg' => 'https://covers.openlibrary.org/b/id/8229600-L.jpg',
    
    // Fantasy
    'lord-rings.jpg' => 'https://covers.openlibrary.org/b/id/8229485-L.jpg',
    'game-thrones.jpg' => 'https://covers.openlibrary.org/b/id/8229490-L.jpg',
    'name-wind.jpg' => 'https://covers.openlibrary.org/b/id/8229605-L.jpg',
    
    // Self-Help
    'power-now.jpg' => 'https://covers.openlibrary.org/b/id/8229610-L.jpg',
    'win-friends.jpg' => 'https://covers.openlibrary.org/b/id/8229615-L.jpg',
    '7-habits.jpg' => 'https://covers.openlibrary.org/b/id/8229620-L.jpg',
    'mindset.jpg' => 'https://covers.openlibrary.org/b/id/8229625-L.jpg',
    
    // Business
    'lean-startup.jpg' => 'https://covers.openlibrary.org/b/id/8229630-L.jpg',
    'zero-one.jpg' => 'https://covers.openlibrary.org/b/id/8229635-L.jpg',
    '100-startup.jpg' => 'https://covers.openlibrary.org/b/id/8229640-L.jpg',
    'good-great.jpg' => 'https://covers.openlibrary.org/b/id/8229645-L.jpg',
    'rich-dad.jpg' => 'https://covers.openlibrary.org/b/id/8229650-L.jpg',
    
    // Biography
    'steve-jobs.jpg' => 'https://covers.openlibrary.org/b/id/8229495-L.jpg',
    'malcolm-x.jpg' => 'https://covers.openlibrary.org/b/id/8229655-L.jpg',
    'long-walk.jpg' => 'https://covers.openlibrary.org/b/id/8229660-L.jpg',
    'glass-castle.jpg' => 'https://covers.openlibrary.org/b/id/8229665-L.jpg',
    
    // Poetry
    'sun-flowers.jpg' => 'https://covers.openlibrary.org/b/id/8229670-L.jpg',
    'milk-honey.jpg' => 'https://covers.openlibrary.org/b/id/8229675-L.jpg',
    'robert-frost.jpg' => 'https://covers.openlibrary.org/b/id/8229680-L.jpg',
    'poetry-handbook.jpg' => 'https://covers.openlibrary.org/b/id/8229685-L.jpg',
    'emily-dickinson.jpg' => 'https://covers.openlibrary.org/b/id/8229690-L.jpg'
];

echo "<h2>📚 Downloading Book Images...</h2>";
echo "<div style='font-family: Arial;'>";

$success = 0;
$failed = 0;

foreach ($images as $filename => $url) {
    $filepath = $upload_dir . $filename;
    
    // Skip if already exists
    if (file_exists($filepath) && filesize($filepath) > 1000) {
        echo "✅ <span style='color:green;'>Already exists:</span> $filename<br>";
        $success++;
        continue;
    }
    
    // Download image
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $image_data = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code == 200 && $image_data && strlen($image_data) > 1000) {
        file_put_contents($filepath, $image_data);
        echo "✅ <span style='color:green;'>Downloaded:</span> $filename (" . round(strlen($image_data)/1024) . " KB)<br>";
        $success++;
    } else {
        echo "❌ <span style='color:red;'>Failed:</span> $filename (HTTP: $http_code)<br>";
        $failed++;
    }
    
    // Small delay to avoid rate limiting
    usleep(100000);
}

echo "</div>";
echo "<hr>";
echo "<h3>📊 Summary:</h3>";
echo "✅ Success: $success images<br>";
echo "❌ Failed: $failed images<br>";
echo "<br>📁 Images saved in: <strong>$upload_dir</strong>";
echo "<br><br><a href='index.php' class='btn btn-primary'>🏠 Go to BookStore</a>";
?>
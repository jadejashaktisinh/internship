<?php



$conn = mysqli_connect("localhost", "root", "", "qrolic");

if (!$conn) {
    die("connection error");
}
$sql = "SELECT DISTINCT  LOWER(REGEXP_REPLACE(post_title, '[[:punct:]]', '')) AS cleaned_title  from  wp_posts where post_type = 'blog' AND post_status = 'publish'";

$result = $conn->execute_query($sql);


// $word = array(
//     "in",
//     "is",
//     "your",
//     "why",
//     "how",
//     "to",
//     "an",
//     "the",
//     "of",
//     "by",
//     "can",
//     "and",
//     "for",
//     "more",
//     "cost",
//     "qrolic",
//     "choose",
//     "qrolics",
//     "get",
//     "guide",
//     "from",
//     "it",
//     "on",
//     "with",
//     "as",
//     "at",
//     "this",
//     "that",
//     "are",
//     "be",
//     "a",
//     "about",
//     "load",
//     "slow",
//     "online",
//     "company",
//     "process",
//     "expert",
//     "checklist",
//     "ways",
//     "businesses",
//     "business",
//     "profile",
//     "review",
//     "reviews",
//     "best",
//     "value",
//     "local",
//     "2024",
//     "2025",
//     "pricing"
// );


$word =  array(
    "in", "is", "your", "why", "how", "to", "an", "the", "of", "by", "can", "and", "for", "more", "cost","gets","customers",
    "qrolic", "choose", "qrolics", "get", "guide", "from", "it", "on", "with", "as", "at", "this", "that",
    "are", "be", "a", "about", "load", "slow", "online", "company", "process", "expert", "checklist",
    "ways", "businesses", "business", "profile", "review", "reviews", "best", "value", "local", "2024",
    "2025", "pricing", "what", "expect", "need", "you", "signs", "platforms", "comparison", "full",
    "breakdown", "features", "success", "rank", "google", "first", "page", "tips", "proven", "tactics",
    "redesign", "outdated", "leads", "s"
);

$file = fopen("indus.csv", "r");
$file2 = fopen("check.txt", "w");
$file3 = fopen("checkloop.txt", "w");
$i = 0;
$total = 0;
while (!feof($file)) {
    global $word;
     $data = fgetcsv($file, null, ",", '"', "\\");

    if (!is_array($data) || empty($data[0])) continue;
    $title = preg_replace('/[^\w\s]/', '', $data[0]);
    $title = strtolower($title);
    $breaked = preg_split('/\s+/', $title);
    $filtered = array_diff($breaked, $word);

  
    $result->data_seek(0);
     while($row  = $result->fetch_assoc()){
        
        similar_text(implode(" ", $filtered), $row["cleaned_title"], $percent);
        $total++;
        if( $percent > 70){
        $i++;
        }
   }

    
    
}
echo "total $total";
echo $i;
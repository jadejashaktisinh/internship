<?php
ini_set("log_errors", 1);
ini_set("error_log", __DIR__ . "/php_error.log");
error_reporting(E_ALL);


$conn = mysqli_connect("localhost", "root", "", "qrolic");

if (!$conn) {
    die("connection error");
}

$file = fopen("matched.csv", "a");


$data = unserialize(base64_decode($argv[1]));

$word = array(
    "in","is","your","why","how","to","an","the","of","by","can","and","for","more","qrolic","choose","qrolics",
    "get","guide","from","it","on","with","as","at","this","that","are","be","a","about",
    "load","slow","online","company","process","expert","checklist","ways","businesses","business",
    "profile","review","reviews","best","value","local","2024","2025","pricing"
);
// $word =  array(
//     "in", "is", "your", "why", "how", "to", "an", "the", "of", "by", "can", "and", "for", "more", "cost","gets","customers",
//     "qrolic", "choose", "qrolics", "get", "guide", "from", "it", "on", "with", "as", "at", "this", "that",
//     "are", "be", "a", "about", "load", "slow", "online", "company", "process", "expert", "checklist",
//     "ways", "businesses", "business", "profile", "review", "reviews", "best", "value", "local", "2024",
//     "2025", "pricing", "what", "expect", "need", "you", "signs", "platforms", "comparison", "full",
//     "breakdown", "features", "success", "rank", "google", "first", "page", "tips", "proven", "tactics",
//     "redesign", "outdated", "leads", "s"
// );


$regex = array_map(function ($title) {
    global $word ;

    $title = preg_replace('/[^\w\s]/', '', $title);
    
    $title = strtolower($title);
    
    $breaked = preg_split('/\s+/', $title);
    
    $filtered = array_diff($breaked, $word);
    
    return "%".implode("%", $filtered)."%";
}, $data);

$i = 0;
foreach ($regex as $reg) {

    $escapedReg = $conn->real_escape_string($reg);
    $sql = "SELECT DISTINCT post_title
FROM wp_posts
WHERE REGEXP_REPLACE(post_title, '[[:punct:]]', '') LIKE '$escapedReg'
  AND post_type = 'blog'
  AND post_status = 'publish'";

        $result =  $conn->execute_query($sql);
        
        
    if($result->num_rows === 0){
        // fputcsv($file,[$data[$i]],",",'"',"\\");
    }else{
        fputcsv($file,[$data[$i]],",",'"',"\\");
    }
    $i++;
}

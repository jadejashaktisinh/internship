<?php


$conn = mysqli_connect("localhost", "root", "", "qrolic");

if (!$conn) {
    die("connection error");
}

$sql = "SELECT DISTINCT wp_terms.name , wp_term_taxonomy.taxonomy FROM wp_terms
        INNER JOIN wp_term_taxonomy ON wp_terms.term_id  =  wp_term_taxonomy.term_id 
        where wp_term_taxonomy.taxonomy = 'location'  ";

$result = $conn->execute_query($sql);



// $replace = '/\[Industry\]/';
$replace = '/\[City\/Area\]/';

$titles = array(
    "Website Development Cost in [City/Area]: Why Qrolic is Your Best Local Value",
    "How to Choose a Web Design Company in [City/Area]: An Expert Checklist from Qrolic",
    "Qrolic's Web Design & Development Process for [City/Area] Businesse",
    "Best Ways [City/Area] Businesses Can Attract More Local Customers Online",
    "[City/Area] Google Business Profile Optimization: Your Guide by Qrolic",
    "How [City/Area] Businesses Can Get More 5-Star Online Reviews",
    "Website Development Cost in [City/Area] (2024 Pricing Guide)",
    "Why [City/Area] Websites Load Slow (And How to Fix It)",
    "Website Development Cost in [City/Area] (2025 Pricing Guide)"
);

// $titles = array("How to Create a [Industry] Website That Gets Customers",
// "[Industry] Website SEO: Rank on Google's First Page with Qrolic's Tips",
// "10 Essential Features Every [Industry] Website Needs for Success",
// "Why Your [Industry] Website Is Slow (5 Fixes from Qrolic Experts)",
// "[Industry] Website Cost: What to Expect in 2025 (Qrolic's Budget Guide)",
// "How to Get More Leads from Your [Industry] Website (Proven Tactics)",
// "Is Your [Industry] Website Outdated? Signs You Need a 2025 Redesign",
// "Best Website Platforms for [Industry] Businesses (Qrolic's Comparison Guide)",
// "[Industry] Website Cost in 2025: Full Pricing Breakdown",
// "Best Website Platforms for [Industry] Businesses");

while ($row = $result->fetch_assoc()) {
         $replaced = array_map(fn($t) => preg_replace($replace, $row["name"], $t), $titles);
        shell_exec('php test.php '.base64_encode(serialize($replaced)));  
}

<?php

$ROOT_DIR = __DIR__;

$KEYWORD_MAPPING = [
    "tms for treatment resistant depression" => "/psychiatry/tms-for-treatment-resistant-depression",
    "tms for major depression" => "/psychiatry/tms-for-major-depression",
    "tms for brain injury" => "/neurology/tms-for-brain-injury-trauma",
    "tms for alzheimer's" => "/neurology/tms-for-alzheimers-dementia",
    "tms for dementia" => "/neurology/tms-for-alzheimers-dementia",
    "tms for fibromuscular dysplasia" => "/neurology/tms-for-fibromuscular-dysplasia",
    "tms for fibromyalgia" => "/neurology/tms-for-fibromyalgia",
    "tms for huntington's disease" => "/neurology/tms-for-huntingtons-disease",
    "tms for huntingtons disease" => "/neurology/tms-for-huntingtons-disease",
    "tms for movement disorders" => "/neurology/tms-for-movement-disorders",
    "tms for neuropathic pain" => "/neurology/tms-for-neuropathic-pain",
    "tms for parkinson's" => "/neurology/tms-for-parkinsons-symptoms",
    "tms for stroke recovery" => "/neurology/tms-for-stroke-recovery",
    "tms for migraine" => "/neurology/tms-for-migraine",
    "tms for bipolar depression" => "/psychiatry/tms-for-bipolar-depression",
    "tms for generalized anxiety" => "/psychiatry/tms-for-generalized-anxiety",
    "tms for panic disorder" => "/psychiatry/tms-for-panic-disorder",
    "tms for depression" => "/tms-for-depression",
    "tms for adhd" => "/psychiatry/tms-for-adhd",
    "tms for ptsd" => "/psychiatry/tms-for-ptsd",
    "tms for ocd" => "/psychiatry/tms-for-ocd",
    "ketamine therapy" => "/what-is-ketamine-therapy",
    "spravato" => "/what-is-spravato",
    "nad+" => "/nad-plus",
    "medical management" => "/medical-management",
    "dr. ritesh amin" => "/dr-ritesh-amin",
    "dr. nalin ranasinghe" => "/dr-nalin-ranasinghe",
    "tms therapy cost" => "/blog/how-much-does-tms-cost-with-insurance",
    "tms cost" => "/blog/how-much-does-tms-cost-with-insurance",
    "tms therapy candidate" => "/blog/who-is-a-good-candidate-for-tms-therapy",
    "tms candidate" => "/blog/who-is-a-good-candidate-for-tms-therapy",
    "tms legitimate" => "/blog/is-tms-legitimate",
    "tms anxiety" => "/blog/does-tms-therapy-work-for-anxiety",
    "ocd age" => "/blog/can-ocd-get-worse-with-age"
];

$MAX_LINKS_PER_KEYWORD = 50;

function process_html_content($html_content, $current_url) {
    global $KEYWORD_MAPPING, $MAX_LINKS_PER_KEYWORD;
    
    preg_match_all('/(<[^>]+>)|([^<]+)/s', $html_content, $matches, PREG_SET_ORDER);
    
    $in_a_tag = false;
    $in_heading_tag = false;
    
    $linked_keywords_count = array_fill_keys(array_keys($KEYWORD_MAPPING), 0);
    
    $new_html = "";
    
    foreach ($matches as $match) {
        if (!empty($match[1])) {
            $tag = $match[1];
            
            if (preg_match('/^<a\b/i', $tag)) {
                $in_a_tag = true;
            } elseif (preg_match('/^<\/a\b/i', $tag)) {
                $in_a_tag = false;
            }
            
            if (preg_match('/^<h[1-6]\b/i', $tag)) {
                $in_heading_tag = true;
            } elseif (preg_match('/^<\/h[1-6]\b/i', $tag)) {
                $in_heading_tag = false;
            }
            
            $new_html .= $tag;
        } elseif (!empty($match[2])) {
            $text = $match[2];
            
            if (!$in_a_tag && !$in_heading_tag) {
                foreach ($KEYWORD_MAPPING as $keyword => $target_url) {
                    if (str_ends_with($target_url, $current_url) || str_ends_with($current_url, $target_url)) {
                        continue;
                    }
                    
                    if ($linked_keywords_count[$keyword] >= $MAX_LINKS_PER_KEYWORD) {
                        continue;
                    }
                    
                    $pattern = '/\b(' . preg_quote($keyword, '/') . ')\b/i';
                    
                    if (preg_match($pattern, $text, $kw_match)) {
                        $original_text = $kw_match[1];
                        $replacement = '<a href="' . $target_url . '">' . $original_text . '</a>';
                        $text = preg_replace($pattern, $replacement, $text, 1);
                        $linked_keywords_count[$keyword]++;
                    }
                }
            }
            $new_html .= $text;
        }
    }
    
    return $new_html;
}

function rsearch($folder, $pattern) {
    $dir = new RecursiveDirectoryIterator($folder);
    $ite = new RecursiveIteratorIterator($dir);
    $files = new RegexIterator($ite, $pattern, RegexIterator::GET_MATCH);
    $fileList = array();
    foreach($files as $file) {
        $fileList = array_merge($fileList, $file);
    }
    return $fileList;
}

function main() {
    global $ROOT_DIR;
    $php_files = rsearch($ROOT_DIR, '/^.+\.php$/i');
    
    $total_files = count($php_files);
    $modified_files = 0;
    
    foreach ($php_files as $file_path) {
        if (strpos($file_path, "apply_internal_links.php") !== false) {
            continue;
        }
        
        $rel_path = str_replace("\\", "/", str_replace($ROOT_DIR . "\\", "", $file_path));
        $current_url = "/" . $rel_path;
        if ($current_url == "/") {
            $current_url = "/";
        }
        
        $content = file_get_contents($file_path);
        
        $new_content = process_html_content($content, $current_url);
        
        if ($new_content !== $content) {
            file_put_contents($file_path, $new_content);
            $modified_files++;
            echo "Modified: $file_path\n";
        }
    }
    
    echo "Done. Modified $modified_files out of $total_files files.\n";
}

main();
?>

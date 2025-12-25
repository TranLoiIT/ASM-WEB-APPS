<?php
function e($s){ return htmlspecialchars($s,ENT_QUOTES,'UTF-8'); }

function slugify($s){
    return strtolower(trim(preg_replace('/[^a-z0-9]+/','-',$s)));
}

function excerpt($s,$n=150){
    $s = strip_tags($s);
    return strlen($s)>$n ? substr($s,0,$n).'...' : $s;
}

function clean_html($html){
    return strip_tags($html,'<p><br><strong><em><ul><ol><li><img><h3><h4>');
}

<?php

function smiley_map() {
    static $map = null;
    if ($map !== null) {
        return $map;
    }
    $map = [
        ':crazy:' => 'crazy.gif',
        ':wink:' => 'wink.gif',
        ':mad:' => 'mad.gif',
        ':sad:' => 'sad.gif',
        ':smile:' => 'smile.gif',
        ':shok:' => 'shok.gif',
        ':biggrin:' => 'biggrin.gif',
        ':D' => 'biggrin.gif',
        ':lol:' => 'lol.gif',
        ':yes:' => 'yes.gif',
        ':wacko:' => 'wacko1.gif',
        ':bad:' => 'bad.gif',
        ':cool:' => 'cool.gif',
        ':airkiss:' => 'air_kiss.gif',
        ':mock:' => 'mocking.gif',
        ':good:' => 'good.gif',
        ':music:' => 'music.gif',
        ':blush:' => 'blush.gif',
        ':rofl:' => 'rofl.gif',
        ':angel:' => 'girl_angel.gif',
        ':sorry:' => 'sorry.gif',
        ':kiss:' => 'kiss.gif',
        ':unknown:' => 'unknown.gif',
        ':bye:' => 'bye2.gif',
        ':dance:' => 'dance.gif',
        ':devil:' => 'diablo.gif',
        ':hi:' => 'hi.gif',
        ':yahoo:' => 'yahoo.gif',
    ];
    return $map;
}

function smiley_replace($escaped) {
    $map = smiley_map();
    uksort($map, function ($a, $b) {
        return strlen($b) - strlen($a);
    });
    $search = [];
    $replace = [];
    foreach ($map as $code => $file) {
        $search[] = $code;
        $replace[] = '<img src="/smilies/' . $file . '" alt="' . $code . '" title="' . $code . '" class="smiley" />';
    }
    return str_replace($search, $replace, $escaped);
}

function smiley_row() {
    $out = '<span class="smileys">';
    foreach (smiley_map() as $code => $file) {
        $out .= '<button type="submit" name="smiley" value="' . $code . '" title="' . $code . '"><img src="/smilies/' . $file . '" alt="' . $code . '" /></button>';
    }
    $out .= '</span>';
    return $out;
}

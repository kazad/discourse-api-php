<?php

error_reporting(E_ALL);

function Redirect($url, $permanent = false)
{
	if (headers_sent() === false)
	{
		header('Location: ' . $url, true, ($permanent === true) ? 301 : 302);
	}
	exit();
}

$title_input = $_GET['title'];
// convert Wikipedia-style title to Discourse-style
$title = str_replace("_", "-", $title_input);
$title = strtolower($title);

if ($title != $title_input) {
	Redirect('/wiki/' . $title);
}

define("ENABLE_CACHE", false);
$cachefile = 'cache/file-'. $title . '.php';
$cachetime = 60 * 60 * 2; // 2 hours in seconds
if (ENABLE_CACHE && file_exists($cachefile) && time() - $cachetime < filemtime($cachefile)) {
	readfile($cachefile);
	exit;
}
ob_start();

// Query Discourse
require_once "lib/DiscourseAPI.php";
$DEFAULT_CATEGORY = 'wiki';
$DEFAULT_TAG = 'Published';
$WIKI_HOME = 'home';
$DISCOURSE_SERVER = 'aha.betterexplained.com';
$API_KEY = 'e5a42088fa016de56d2c8829c98fa53ff478c4c25eaf871015d14d3adb5f7a1d';
$api = new DiscourseAPI($DISCOURSE_SERVER, $API_KEY);

// Render Content
$TITLE = '';
$CONTENT = '';
$EDIT_URL = '';
$IS_HOME = false;

if (!$title) {
	$IS_HOME = true;
	$title = $WIKI_HOME;
}

$r = $api->getTopic($title);

$success = $r->http_code == 200;
if (!$success) {
	$CONTENT = 'Topic not found';
	header("HTTP/1.0 404 Not Found");
}
else {
	$topic = $r->apiresult;
	$post = $topic->post_stream->posts[0];
	$TITLE = $topic->fancy_title;
	$EDIT_URL = "http://{$DISCOURSE_SERVER}/t/{$topic->slug}";
	$CONTENT = $post->cooked;
}

if ($IS_HOME) {

	$r = $api->getTag($DEFAULT_TAG);
	$Published = array();

	$CONTENT .= '<h2>Published Topics</h2>';
	$CONTENT .= '<ul>';
	foreach($r->apiresult->topic_list->topics as $topic) {
		$CONTENT .= "<li><a href='{$topic->slug}'>{$topic->fancy_title}</a></li>";
		$Published[$topic->slug] = true;
	}
	$CONTENT .= '</ul>';


	$r = $api->getCategory($DEFAULT_CATEGORY);
	$CONTENT .= '<h2>Work In Progress</h2>';
	$CONTENT .= '<ul>';
	foreach($r->apiresult->topic_list->topics as $topic) {
		if ($Published[$topic->slug]) {
			continue;
		}
		$CONTENT .= "<li><a href='{$topic->slug}'>{$topic->fancy_title}</a></li>";
	}
	$CONTENT .= '</ul>';
}	

include "template.php";

// Output done. Save to file.
if (ENABLE_CACHE) {
	$fp = fopen($cachefile, 'w');
	fwrite($fp, ob_get_contents());
	fclose($fp);
}

ob_end_flush();
?>
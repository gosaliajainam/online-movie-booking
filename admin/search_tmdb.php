<?php
// search_tmdb.php

// IMPORTANT: Paste your TMDb API Key here
$tmdb_api_key = "924eedc83e8a2189cbae9ab84790c719";

// Check if a search query was sent
if (empty($_GET['query'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'No search query provided.']);
    exit;
}

// Get the movie name from the request and prepare it for the URL
$movie_query = urlencode($_GET['query']);

// Construct the TMDb Search API URL
$api_url = "https://api.themoviedb.org/3/search/movie?api_key={$tmdb_api_key}&query={$movie_query}";

// Use cURL to make the API request
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$response = curl_exec($ch);
curl_close($ch);

// Set the content type header to JSON and send the response back
header('Content-Type: application/json');
echo $response;
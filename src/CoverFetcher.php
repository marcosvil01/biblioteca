<?php
namespace App;

class CoverFetcher
{
    public static function findCoverUrl(string $title, ?string $author = null): ?string
    {
        // Try Open Library first
        $base = 'https://openlibrary.org/search.json';
        $query = '?title=' . rawurlencode($title);
        if ($author) {
            $query .= '&author=' . rawurlencode($author);
        }
        $url = $base . $query . '&limit=1';

        $json = @file_get_contents($url);
        if ($json) {
            $data = json_decode($json, true);
            if (!empty($data['docs'][0])) {
                $doc = $data['docs'][0];
                if (!empty($doc['cover_i'])) {
                    return 'https://covers.openlibrary.org/b/id/' . $doc['cover_i'] . '-L.jpg';
                }
                if (!empty($doc['isbn'][0])) {
                    return 'https://covers.openlibrary.org/b/isbn/' . $doc['isbn'][0] . '-L.jpg';
                }
            }
        }

        // Fallback to Google Books API
        $gq = 'https://www.googleapis.com/books/v1/volumes?q=' . rawurlencode($title . ($author ? ' ' . $author : '')) . '&maxResults=1';
        $gjson = @file_get_contents($gq);
        if ($gjson) {
            $gdata = json_decode($gjson, true);
            if (!empty($gdata['items'][0]['volumeInfo'])) {
                $v = $gdata['items'][0]['volumeInfo'];
                if (!empty($v['imageLinks']['thumbnail'])) {
                    // Google returns thumbnails with http:, convert to https
                    $thumb = $v['imageLinks']['thumbnail'];
                    $thumb = preg_replace('#^http:#', 'https:', $thumb);
                    return $thumb;
                }
                if (!empty($v['industryIdentifiers'][0]['identifier'])) {
                    $isbn = $v['industryIdentifiers'][0]['identifier'];
                    return 'https://covers.openlibrary.org/b/isbn/' . $isbn . '-L.jpg';
                }
            }
        }

        return null;
    }

    public static function fetchAndSave(string $title, ?string $author, string $destDir, int $id): ?string
    {
        $coverUrl = self::findCoverUrl($title, $author);
        if ($coverUrl === null) {
            return null;
        }
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0755, true);
        }
        $img = @file_get_contents($coverUrl);
        if ($img === false) {
            return null;
        }
        $info = @getimagesizefromstring($img);
        $ext = 'jpg';
        if ($info && !empty($info['mime'])) {
            $mime = $info['mime'];
            if ($mime === 'image/png') $ext = 'png';
            elseif ($mime === 'image/gif') $ext = 'gif';
            else $ext = 'jpg';
        }
        $filename = $id . '.' . $ext;
        $path = rtrim($destDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
        $written = @file_put_contents($path, $img);
        if ($written === false) {
            return null;
        }
        // Return project-relative web path like data/covers/{id}.jpg
        $projectRoot = realpath(__DIR__ . '/../');
        $rel = str_replace('\\', '/', str_replace(str_replace('\\','/',$projectRoot) . '/', '', str_replace('\\','/',$path)));
        return $rel;
    }
}

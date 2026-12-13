<?
$visitCounter = 0;
if (isset($_COOKIE['visitCounter'])) {
    $visitCounter = (int) $_COOKIE['visitCounter'];
    }
    $visitCounter++;
    $lastVisit = '';

if (isset($_COOKIE['lastVisit'])) {
    $lastVisit = date('d-m-Y H:i:s', (int) $_COOKIE['lastVisit']);
}
setcookie('visitCounter', (string) $visitCounter, 0, '/');

if (
    !isset($_COOKIE['lastVisit']) ||
    date('d-m-Y', (int) $_COOKIE['lastVisit']) != date('d-m-Y')
) {
    setcookie('lastVisit', (string) time(), 0, '/');
}

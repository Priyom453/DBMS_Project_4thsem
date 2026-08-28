<?php
require_once '../includes/db.php';
requireLogin();
header('Content-Type: application/json');
$action = $_GET['action'] ?? 'list';
$uid = userId();

switch($action){

// ── MOVIES ────────────────────────────────────────────────────
case 'list':
    $r = $conn->query("SELECT * FROM v_movie_summary ORDER BY release_year DESC");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'trending':
    $r = $conn->query("SELECT * FROM v_movie_summary WHERE status='Released' ORDER BY trending_score DESC, avg_rating DESC, view_count DESC LIMIT 10");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'topRated':
    $r = $conn->query("SELECT * FROM v_movie_summary WHERE rating_count>0 ORDER BY avg_rating DESC, rating_count DESC LIMIT 12");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'upcoming':
    $r = $conn->query("SELECT * FROM v_movie_summary WHERE status='Upcoming' ORDER BY release_date");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'search':
    $kw = '%' . $conn->real_escape_string($_GET['q'] ?? '') . '%';
    $gn = $conn->real_escape_string($_GET['genre'] ?? '');
    $cert = $conn->real_escape_string($_GET['cert'] ?? '');
    $sql = "SELECT * FROM v_movie_summary WHERE 1=1";
    if(trim($kw,'%')) $sql .= " AND (title LIKE '$kw' OR director LIKE '$kw' OR genres LIKE '$kw')";
    if($gn) $sql .= " AND FIND_IN_SET('$gn',REPLACE(genres,', ',','))>0";
    if($cert) $sql .= " AND certificate='$cert'";
    $sql .= " ORDER BY avg_rating DESC";
    $r = $conn->query($sql); $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'get':
    $id = intval($_GET['id']);
    // $conn->query("UPDATE movies SET view_count=view_count+1 WHERE movie_id=$id"); // disabled due to trigger conflict
    $r = $conn->query("SELECT * FROM v_movie_summary WHERE movie_id=$id");
    $movie = $r->fetch_assoc();
    // Reviews
    $rr = $conn->query("SELECT r.*,u.username FROM ratings r LEFT JOIN users u ON r.user_id=u.user_id WHERE r.movie_id=$id AND r.is_approved=1 ORDER BY r.rated_at DESC");
    $reviews = []; while($row = $rr->fetch_assoc()) $reviews[] = $row;
    $movie['reviews'] = $reviews;
    // User state
    $wl = $conn->query("SELECT id FROM watchlist WHERE user_id=$uid AND movie_id=$id");
    $movie['in_watchlist'] = $wl->num_rows > 0;
    $fav = $conn->query("SELECT id FROM favorites WHERE user_id=$uid AND movie_id=$id");
    $movie['in_favorites'] = $fav->num_rows > 0;
    $rv = $conn->query("SELECT rating_id FROM ratings WHERE user_id=$uid AND movie_id=$id");
    $movie['already_reviewed'] = $rv->num_rows > 0;
    // Showtimes
    $sh = $conn->query("SELECT s.*,c.name AS cinema_name,c.location FROM showtimes s JOIN cinemas c ON s.cinema_id=c.cinema_id WHERE s.movie_id=$id AND s.show_date>=CURDATE() AND s.status='Active' ORDER BY s.show_date,s.show_time LIMIT 8");
    $showtimes = []; while($row = $sh->fetch_assoc()) $showtimes[] = $row;
    $movie['showtimes'] = $showtimes;
    // Cast
    $ca = $conn->query("SELECT a.*,ma.role_name FROM actors a JOIN movie_actors ma ON a.actor_id=ma.actor_id WHERE ma.movie_id=$id ORDER BY a.name");
    $cast = []; while($row = $ca->fetch_assoc()) $cast[] = $row;
    $movie['cast'] = $cast;
    echo json_encode($movie); break;

case 'genres':
    $r = $conn->query("SELECT * FROM genres ORDER BY name");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

// ── SERIES ────────────────────────────────────────────────────
case 'seriesList':
    $r = $conn->query("SELECT * FROM v_series_summary ORDER BY start_year DESC");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'seriesTrending':
    $r = $conn->query("SELECT * FROM v_series_summary WHERE status='Ongoing' OR status='Ended' ORDER BY trending_score DESC, avg_rating DESC, view_count DESC LIMIT 10");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'seriesTopRated':
    $r = $conn->query("SELECT * FROM v_series_summary WHERE rating_count>0 ORDER BY avg_rating DESC, rating_count DESC LIMIT 12");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'seriesSearch':
    $kw = '%' . $conn->real_escape_string($_GET['q'] ?? '') . '%';
    $gn = $conn->real_escape_string($_GET['genre'] ?? '');
    $sql = "SELECT * FROM v_series_summary WHERE 1=1";
    if(trim($kw,'%')) $sql .= " AND (title LIKE '$kw' OR genres LIKE '$kw')";
    if($gn) $sql .= " AND FIND_IN_SET('$gn',REPLACE(genres,', ',','))>0";
    $sql .= " ORDER BY avg_rating DESC";
    $r = $conn->query($sql); $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'getSeries':
    $id = intval($_GET['id']);
    $conn->query("UPDATE series SET view_count=view_count+1 WHERE series_id=$id");
    $r = $conn->query("SELECT * FROM v_series_summary WHERE series_id=$id");
    $series = $r->fetch_assoc();
    // Episodes by season
    $ep = $conn->query("SELECT * FROM series_episodes WHERE series_id=$id ORDER BY season, episode_no");
    $episodes = []; while($row = $ep->fetch_assoc()) $episodes[] = $row;
    $series['episodes'] = $episodes;
    // Reviews
    $rr = $conn->query("SELECT r.*,u.username FROM series_ratings r LEFT JOIN users u ON r.user_id=u.user_id WHERE r.series_id=$id AND r.is_approved=1 ORDER BY r.rated_at DESC");
    $reviews = []; while($row = $rr->fetch_assoc()) $reviews[] = $row;
    $series['reviews'] = $reviews;
    // Cast
    $ca = $conn->query("SELECT a.*,sa.role_name FROM actors a JOIN series_actors sa ON a.actor_id=sa.actor_id WHERE sa.series_id=$id ORDER BY a.name");
    $cast = []; while($row = $ca->fetch_assoc()) $cast[] = $row;
    $series['cast'] = $cast;
    // User state
    $wl = $conn->query("SELECT id FROM series_watchlist WHERE user_id=$uid AND series_id=$id");
    $series['in_watchlist'] = $wl->num_rows > 0;
    $fav = $conn->query("SELECT id FROM series_favorites WHERE user_id=$uid AND series_id=$id");
    $series['in_favorites'] = $fav->num_rows > 0;
    $rv = $conn->query("SELECT rating_id FROM series_ratings WHERE user_id=$uid AND series_id=$id");
    $series['already_reviewed'] = $rv->num_rows > 0;
    echo json_encode($series); break;

// ── SERIES WATCHLIST ──────────────────────────────────────────
case 'seriesWatchlist':
    $r = $conn->query("SELECT sw.*,s.title,s.start_year,s.avg_rating,s.status,s.genres,s.poster,s.rating_count,s.episode_count,s.season_count FROM series_watchlist sw JOIN v_series_summary s ON sw.series_id=s.series_id WHERE sw.user_id=$uid ORDER BY sw.added_at DESC");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'toggleSeriesWatchlist':
    $d = json_decode(file_get_contents('php://input'), true);
    $sid = intval($d['seriesId']);
    $check = $conn->query("SELECT id FROM series_watchlist WHERE user_id=$uid AND series_id=$sid");
    if($check->num_rows > 0){
        $conn->query("DELETE FROM series_watchlist WHERE user_id=$uid AND series_id=$sid");
        echo json_encode(['success'=>true,'action'=>'removed']);
    } else {
        $conn->query("INSERT INTO series_watchlist (user_id,series_id) VALUES ($uid,$sid)");
        echo json_encode(['success'=>true,'action'=>'added']);
    }
    break;

// ── SERIES FAVORITES ──────────────────────────────────────────
case 'seriesFavorites':
    $r = $conn->query("SELECT sf.*,s.title,s.start_year,s.avg_rating,s.status,s.genres,s.poster,s.rating_count,s.episode_count,s.season_count FROM series_favorites sf JOIN v_series_summary s ON sf.series_id=s.series_id WHERE sf.user_id=$uid ORDER BY sf.added_at DESC");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'toggleSeriesFavorite':
    $d = json_decode(file_get_contents('php://input'), true);
    $sid = intval($d['seriesId']);
    $check = $conn->query("SELECT id FROM series_favorites WHERE user_id=$uid AND series_id=$sid");
    if($check->num_rows > 0){
        $conn->query("DELETE FROM series_favorites WHERE user_id=$uid AND series_id=$sid");
        echo json_encode(['success'=>true,'action'=>'removed']);
    } else {
        $conn->query("INSERT INTO series_favorites (user_id,series_id) VALUES ($uid,$sid)");
        echo json_encode(['success'=>true,'action'=>'added']);
    }
    break;

// ── SERIES RATINGS ────────────────────────────────────────────
case 'addSeriesRating':
    $d = json_decode(file_get_contents('php://input'), true);
    $sid = intval($d['seriesId']);
    $check = $conn->query("SELECT rating_id FROM series_ratings WHERE series_id=$sid AND user_id=$uid");
    if($check->num_rows > 0){ echo json_encode(['success'=>false,'error'=>'Already reviewed this series']); break; }
    $reviewer = currentUser();
    $sc = floatval($d['score']);
    $txt = $conn->real_escape_string($d['reviewText'] ?? '');
    $conn->query("INSERT INTO series_ratings (series_id,user_id,reviewer,score,review_text) VALUES ($sid,$uid,'$reviewer',$sc,'$txt')");
    echo json_encode(['success'=>true]); break;

// ── MOVIE WATCHLIST ───────────────────────────────────────────
case 'watchlist':
    $r = $conn->query("SELECT w.*,m.title,m.release_year,m.avg_rating,m.status,m.genres,m.director,m.poster,m.rating_count FROM watchlist w JOIN v_movie_summary m ON w.movie_id=m.movie_id WHERE w.user_id=$uid ORDER BY w.added_at DESC");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'toggleWatchlist':
    $d = json_decode(file_get_contents('php://input'), true);
    $mid = intval($d['movieId']);
    $check = $conn->query("SELECT id FROM watchlist WHERE user_id=$uid AND movie_id=$mid");
    if($check->num_rows > 0){
        $conn->query("DELETE FROM watchlist WHERE user_id=$uid AND movie_id=$mid");
        echo json_encode(['success'=>true,'action'=>'removed']);
    } else {
        $conn->query("INSERT INTO watchlist (user_id,movie_id) VALUES ($uid,$mid)");
        echo json_encode(['success'=>true,'action'=>'added']);
    }
    break;

// ── MOVIE FAVORITES ───────────────────────────────────────────
case 'favorites':
    $r = $conn->query("SELECT f.*,m.title,m.release_year,m.avg_rating,m.status,m.genres,m.director,m.poster,m.rating_count FROM favorites f JOIN v_movie_summary m ON f.movie_id=m.movie_id WHERE f.user_id=$uid ORDER BY f.added_at DESC");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'toggleFavorite':
    $d = json_decode(file_get_contents('php://input'), true);
    $mid = intval($d['movieId']);
    $check = $conn->query("SELECT id FROM favorites WHERE user_id=$uid AND movie_id=$mid");
    if($check->num_rows > 0){
        $conn->query("DELETE FROM favorites WHERE user_id=$uid AND movie_id=$mid");
        echo json_encode(['success'=>true,'action'=>'removed']);
    } else {
        $conn->query("INSERT INTO favorites (user_id,movie_id) VALUES ($uid,$mid)");
        echo json_encode(['success'=>true,'action'=>'added']);
    }
    break;

// ── MOVIE RATINGS ─────────────────────────────────────────────
case 'addRating':
    $d = json_decode(file_get_contents('php://input'), true);
    $mid = intval($d['movieId']);
    $check = $conn->query("SELECT rating_id FROM ratings WHERE movie_id=$mid AND user_id=$uid");
    if($check->num_rows > 0){ echo json_encode(['success'=>false,'error'=>'Already reviewed this movie']); break; }
    $reviewer = currentUser();
    $sc = floatval($d['score']);
    $txt = $conn->real_escape_string($d['reviewText'] ?? '');
    $conn->query("INSERT INTO ratings (movie_id,user_id,reviewer,score,review_text) VALUES ($mid,$uid,'$reviewer',$sc,'$txt')");
    // Badges
    $rc = $conn->query("SELECT COUNT(*) c FROM ratings WHERE user_id=$uid")->fetch_assoc()['c'];
    if($rc == 1)  $conn->query("INSERT IGNORE INTO user_badges (user_id,badge_name,badge_icon) VALUES ($uid,'First Review','⭐')");
    if($rc >= 5)  $conn->query("INSERT IGNORE INTO user_badges (user_id,badge_name,badge_icon) VALUES ($uid,'Critic','🎭')");
    if($rc >= 10) $conn->query("INSERT IGNORE INTO user_badges (user_id,badge_name,badge_icon) VALUES ($uid,'Top Critic','🏆')");
    if($rc >= 25) $conn->query("INSERT IGNORE INTO user_badges (user_id,badge_name,badge_icon) VALUES ($uid,'Movie Buff','🎬')");
    echo json_encode(['success'=>true]); break;

case 'myReviews':
    $r = $conn->query("SELECT r.*,m.title,m.poster FROM ratings r JOIN movies m ON r.movie_id=m.movie_id WHERE r.user_id=$uid ORDER BY r.rated_at DESC");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

// ── BOOKINGS ──────────────────────────────────────────────────
case 'myBookings':
    $r = $conn->query("SELECT * FROM v_booking_summary WHERE user_id=$uid ORDER BY booked_at DESC");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

case 'book':
    $d = json_decode(file_get_contents('php://input'), true);
    if(!$d){ echo json_encode(['success'=>false,'error'=>'Invalid request data']); break; }
    $sid = intval($d['showtimeId'] ?? 0);
    $stype = $conn->real_escape_string($d['seatType'] ?? 'Normal');
    $num = max(1, intval($d['numSeats'] ?? 1));
    $actualUid = intval($uid);
    if(!$actualUid){ echo json_encode(['success'=>false,'error'=>'Please login again']); break; }
    if(!$sid){ echo json_encode(['success'=>false,'error'=>'Invalid showtime']); break; }
    $showRes = $conn->query("SELECT * FROM showtimes WHERE showtime_id=$sid AND status='Active'");
    if(!$showRes || $showRes->num_rows === 0){ echo json_encode(['success'=>false,'error'=>'Showtime not found or not active']); break; }
    $show = $showRes->fetch_assoc();
    if($show['seats_available'] < $num){ echo json_encode(['success'=>false,'error'=>'Only '.$show['seats_available'].' seats available']); break; }
    $price = floatval($stype === 'VIP' ? $show['price_vip'] : ($stype === 'Premium' ? $show['price_premium'] : $show['price_normal']));
    $total = round($price * $num, 2);
    $ref = 'BK' . date('Y') . str_pad(rand(1,99999), 5, '0', STR_PAD_LEFT);
    $ins = $conn->query("INSERT INTO bookings (booking_ref,user_id,showtime_id,seat_type,num_seats,total_price) VALUES ('$ref',$actualUid,$sid,'$stype',$num,$total)");
    if($ins){
        $conn->query("UPDATE showtimes SET seats_available=seats_available-$num WHERE showtime_id=$sid");
        echo json_encode(['success'=>true,'bookingRef'=>$ref,'totalPrice'=>$total]);
    } else {
        echo json_encode(['success'=>false,'error'=>'Booking failed: '.$conn->error]);
    }
    break;

case 'cancelBooking':
    $d = json_decode(file_get_contents('php://input'), true);
    $bid = intval($d['bookingId']);
    $check = $conn->query("SELECT booking_id,showtime_id,num_seats FROM bookings WHERE booking_id=$bid AND user_id=$uid AND status='Confirmed'");
    if($check->num_rows === 0){ echo json_encode(['success'=>false,'error'=>'Booking not found']); break; }
    $bk = $check->fetch_assoc();
    $conn->query("UPDATE bookings SET status='Cancelled' WHERE booking_id=$bid");
    $conn->query("UPDATE showtimes SET seats_available=seats_available+{$bk['num_seats']} WHERE showtime_id={$bk['showtime_id']}");
    echo json_encode(['success'=>true]); break;

// ── POLLS ─────────────────────────────────────────────────────
case 'polls':
    $r = $conn->query("SELECT p.* FROM polls p WHERE p.is_active=1 ORDER BY p.created_at DESC");
    $rows = [];
    while($row = $r->fetch_assoc()){
        $opts = $conn->query("SELECT po.*,m.title AS mt FROM poll_options po LEFT JOIN movies m ON po.movie_id=m.movie_id WHERE po.poll_id={$row['poll_id']}");
        $row['options'] = []; while($o = $opts->fetch_assoc()) $row['options'][] = $o;
        $voted = $conn->query("SELECT option_id FROM poll_votes WHERE poll_id={$row['poll_id']} AND user_id=$uid");
        $row['user_voted'] = $voted->num_rows > 0;
        if($row['user_voted']){ $v = $voted->fetch_assoc(); $row['voted_option'] = $v['option_id']; }
        $rows[] = $row;
    }
    echo json_encode($rows); break;

case 'vote':
    $d = json_decode(file_get_contents('php://input'), true);
    $pid = intval($d['pollId']); $oid = intval($d['optionId']);
    $check = $conn->query("SELECT vote_id FROM poll_votes WHERE poll_id=$pid AND user_id=$uid");
    if($check->num_rows > 0){ echo json_encode(['success'=>false,'error'=>'Already voted']); break; }
    $conn->query("INSERT INTO poll_votes (poll_id,option_id,user_id) VALUES ($pid,$oid,$uid)");
    echo json_encode(['success'=>true]); break;

// ── NEWS ──────────────────────────────────────────────────────
case 'news':
    $r = $conn->query("SELECT n.*,m.title AS movie_title,u.username FROM news_feed n LEFT JOIN movies m ON n.movie_id=m.movie_id LEFT JOIN users u ON n.posted_by=u.user_id ORDER BY n.posted_at DESC LIMIT 10");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

// ── LEADERBOARD ───────────────────────────────────────────────
case 'leaderboard':
    $r = $conn->query("SELECT * FROM v_leaderboard LIMIT 10");
    $rows = []; while($row = $r->fetch_assoc()) $rows[] = $row;
    echo json_encode($rows); break;

// ── ACTOR PROFILE ─────────────────────────────────────────────
case 'actorProfile':
    $id = intval($_GET['id']);
    $actor = $conn->query("SELECT * FROM actors WHERE actor_id=$id")->fetch_assoc();
    $mv = $conn->query("SELECT m.movie_id,m.title,m.release_year,m.avg_rating,m.poster,m.status,ma.role_name FROM movies m JOIN movie_actors ma ON m.movie_id=ma.movie_id WHERE ma.actor_id=$id ORDER BY m.release_year DESC");
    $movies = []; while($row = $mv->fetch_assoc()) $movies[] = $row;
    $sv = $conn->query("SELECT s.series_id,s.title,s.start_year,s.avg_rating,s.poster,s.status,sa.role_name FROM series s JOIN series_actors sa ON s.series_id=sa.series_id WHERE sa.actor_id=$id ORDER BY s.start_year DESC");
    $series = []; while($row = $sv->fetch_assoc()) $series[] = $row;
    echo json_encode(['actor'=>$actor,'movies'=>$movies,'series'=>$series]); break;

// ── DIRECTOR PROFILE ──────────────────────────────────────────
case 'directorProfile':
    $id = intval($_GET['id']);
    $dir = $conn->query("SELECT * FROM directors WHERE director_id=$id")->fetch_assoc();
    $mv = $conn->query("SELECT movie_id,title,release_year,avg_rating,box_office,status,genres,poster FROM v_movie_summary WHERE director_id=$id ORDER BY release_year DESC");
    $movies = []; while($row = $mv->fetch_assoc()) $movies[] = $row;
    $stats = $conn->query("SELECT COUNT(*) total,ROUND(AVG(avg_rating),1) avg_r,SUM(box_office) total_box FROM movies WHERE director_id=$id")->fetch_assoc();
    echo json_encode(['director'=>$dir,'movies'=>$movies,'stats'=>$stats]); break;

// ── COMPARE ───────────────────────────────────────────────────
case 'compare':
    $id1 = intval($_GET['id1']); $id2 = intval($_GET['id2']);
    $m1 = $conn->query("SELECT * FROM v_movie_summary WHERE movie_id=$id1")->fetch_assoc();
    $m2 = $conn->query("SELECT * FROM v_movie_summary WHERE movie_id=$id2")->fetch_assoc();
    echo json_encode(['movie1'=>$m1,'movie2'=>$m2]); break;

// ── PROFILE ───────────────────────────────────────────────────
case 'profile':
    $u = $conn->query("SELECT u.user_id,u.username,u.email,u.created_at,
        COUNT(DISTINCT r.rating_id) AS review_count,
        COUNT(DISTINCT w.movie_id) AS watchlist_count,
        COUNT(DISTINCT fav.movie_id) AS favorites_count,
        COUNT(DISTINCT b.booking_id) AS booking_count,
        COUNT(DISTINCT sr.rating_id) AS series_review_count,
        COUNT(DISTINCT sw.series_id) AS series_watchlist_count,
        ROUND(AVG(r.score),1) AS avg_score
        FROM users u
        LEFT JOIN ratings r ON u.user_id=r.user_id
        LEFT JOIN watchlist w ON u.user_id=w.user_id
        LEFT JOIN favorites fav ON u.user_id=fav.user_id
        LEFT JOIN bookings b ON u.user_id=b.user_id AND b.status!='Cancelled'
        LEFT JOIN series_ratings sr ON u.user_id=sr.user_id
        LEFT JOIN series_watchlist sw ON u.user_id=sw.user_id
        WHERE u.user_id=$uid GROUP BY u.user_id")->fetch_assoc();
    $reviews_r = $conn->query("SELECT r.score,r.review_text,r.rated_at,m.title,m.poster FROM ratings r JOIN movies m ON r.movie_id=m.movie_id WHERE r.user_id=$uid ORDER BY r.rated_at DESC LIMIT 6");
    $reviews = []; while($row = $reviews_r->fetch_assoc()) $reviews[] = $row;
    $badges_r = $conn->query("SELECT * FROM user_badges WHERE user_id=$uid ORDER BY earned_at DESC");
    $badges = []; while($row = $badges_r->fetch_assoc()) $badges[] = $row;
    echo json_encode(['profile'=>$u,'recent_reviews'=>$reviews,'badges'=>$badges]); break;

default:
    echo json_encode(['error'=>'Unknown action']);
}
$conn->close();
?>

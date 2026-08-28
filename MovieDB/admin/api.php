<?php
require_once '../includes/db.php';
requireAdmin();

// ── SERIES POSTER UPLOAD ─────────────────────────────────────
if(isset($_FILES['series_poster'])){
    header('Content-Type: application/json');
    $id=intval($_POST['series_id']??0);
    $file=$_FILES['series_poster'];
    $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    $allowed=['jpg','jpeg','png','webp'];
    if(!in_array($ext,$allowed)){echo json_encode(['success'=>false,'error'=>'Only JPG/PNG/WebP allowed']);exit;}
    if($file['size']>5*1024*1024){echo json_encode(['success'=>false,'error'=>'Max 5MB']);exit;}
    $dir=$_SERVER['DOCUMENT_ROOT'].'/MovieDB/uploads/series/';
    if(!is_dir($dir))mkdir($dir,0755,true);
    $fname='series_'.$id.'_'.time().'.'.$ext;
    $path=$dir.$fname;
    if(move_uploaded_file($file['tmp_name'],$path)){
        $url='/MovieDB/uploads/series/'.$fname;
        $conn->query("UPDATE series SET poster='$url' WHERE series_id=$id");
        echo json_encode(['success'=>true,'poster'=>$url]);
    } else echo json_encode(['success'=>false,'error'=>'Upload failed']);
    exit;
}

// ── ACTOR PHOTO UPLOAD ───────────────────────────────────────
if(isset($_FILES['actor_photo'])){
    header('Content-Type: application/json');
    $id=intval($_POST['actor_id']??0);
    $file=$_FILES['actor_photo'];
    $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    $allowed=['jpg','jpeg','png','webp'];
    if(!in_array($ext,$allowed)){echo json_encode(['success'=>false,'error'=>'Only JPG/PNG/WebP allowed']);exit;}
    if($file['size']>5*1024*1024){echo json_encode(['success'=>false,'error'=>'Max 5MB']);exit;}
    $dir=$_SERVER['DOCUMENT_ROOT'].'/MovieDB/uploads/actors/';
    if(!is_dir($dir))mkdir($dir,0755,true);
    $fname='actor_'.$id.'_'.time().'.'.$ext;
    $path=$dir.$fname;
    if(move_uploaded_file($file['tmp_name'],$path)){
        $url='/MovieDB/uploads/actors/'.$fname;
        $conn->query("UPDATE actors SET photo='$url' WHERE actor_id=$id");
        echo json_encode(['success'=>true,'photo'=>$url]);
    } else echo json_encode(['success'=>false,'error'=>'Upload failed']);
    exit;
}

// ── MOVIE POSTER UPLOAD ──────────────────────────────────────
if(isset($_FILES['poster'])){
    header('Content-Type: application/json');
    $id=intval($_POST['movie_id']??0);
    $file=$_FILES['poster'];
    $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    $allowed=['jpg','jpeg','png','webp'];
    if(!in_array($ext,$allowed)){echo json_encode(['success'=>false,'error'=>'Only JPG/PNG/WebP allowed']);exit;}
    if($file['size']>5*1024*1024){echo json_encode(['success'=>false,'error'=>'Max 5MB']);exit;}
    $dir=$_SERVER['DOCUMENT_ROOT'].'/MovieDB/uploads/posters/';
    if(!is_dir($dir))mkdir($dir,0755,true);
    $fname='movie_'.$id.'_'.time().'.'.$ext;
    $path=$dir.$fname;
    if(move_uploaded_file($file['tmp_name'],$path)){
        $url='/MovieDB/uploads/posters/'.$fname;
        $conn->query("UPDATE movies SET poster='$url' WHERE movie_id=$id");
        echo json_encode(['success'=>true,'poster'=>$url]);
    } else echo json_encode(['success'=>false,'error'=>'Upload failed']);
    exit;
}

header('Content-Type: application/json');
$action=$_GET['action']??'list';

switch($action){

// ── DASHBOARD ────────────────────────────────────────────────
case 'stats':
    $total=$conn->query("SELECT COUNT(*) c FROM movies WHERE status!='Archived'")->fetch_assoc()['c'];
    $released=$conn->query("SELECT COUNT(*) c FROM movies WHERE status='Released'")->fetch_assoc()['c'];
    $upcoming=$conn->query("SELECT COUNT(*) c FROM movies WHERE status='Upcoming'")->fetch_assoc()['c'];
    $avgR=$conn->query("SELECT ROUND(AVG(avg_rating),1) c FROM movies WHERE avg_rating>0")->fetch_assoc()['c'];
    $box=$conn->query("SELECT SUM(box_office) c FROM movies")->fetch_assoc()['c'];
    $users=$conn->query("SELECT COUNT(*) c FROM users WHERE role='user'")->fetch_assoc()['c'];
    $bookings=$conn->query("SELECT COUNT(*) c FROM bookings WHERE status='Confirmed'")->fetch_assoc()['c'];
    $revenue=$conn->query("SELECT SUM(total_price) c FROM bookings WHERE status!='Cancelled'")->fetch_assoc()['c'];
    $seriesCount=$conn->query("SELECT COUNT(*) c FROM series")->fetch_assoc()['c'];
    echo json_encode(compact('total','released','upcoming','avgR','box','users','bookings','revenue','seriesCount')); break;

// ── MOVIES ───────────────────────────────────────────────────
case 'list':
    $r=$conn->query("SELECT * FROM v_movie_summary ORDER BY release_year DESC");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'search':
    $kw='%'.$conn->real_escape_string($_GET['q']??'').'%';
    $st=$conn->real_escape_string($_GET['status']??'');
    $gn=$conn->real_escape_string($_GET['genre']??'');
    $yf=intval($_GET['yearFrom']??0);
    $yt=intval($_GET['yearTo']??0);
    $sql="SELECT * FROM v_movie_summary WHERE 1=1";
    if(trim($kw,'%'))$sql.=" AND (title LIKE '$kw' OR director LIKE '$kw')";
    if($st)$sql.=" AND status='$st'";
    if($gn)$sql.=" AND FIND_IN_SET('$gn',REPLACE(genres,', ',','))>0";
    if($yf)$sql.=" AND release_year>=$yf";
    if($yt)$sql.=" AND release_year<=$yt";
    $sql.=" ORDER BY avg_rating DESC";
    $r=$conn->query($sql);$rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'get':
    $id=intval($_GET['id']);
    $r=$conn->query("SELECT * FROM v_movie_summary WHERE movie_id=$id");
    $movie=$r->fetch_assoc();
    $gr=$conn->query("SELECT genre_id FROM movie_genres WHERE movie_id=$id");
    $gids=[];while($g=$gr->fetch_assoc())$gids[]=$g['genre_id'];
    $movie['genre_ids']=$gids;
    echo json_encode($movie); break;

case 'add':
    $d=json_decode(file_get_contents('php://input'),true);
    $title=$conn->real_escape_string($d['title']);
    $year=intval($d['releaseYear']);
    $dur=intval($d['durationMin']);
    $lang=$conn->real_escape_string($d['language']??'English');
    $dirId=intval($d['directorId'])?:'NULL';
    $status=$conn->real_escape_string($d['status']??'Released');
    $box=intval($d['boxOffice']??0);
    $desc=$conn->real_escape_string($d['description']??'');
    $trailer=$conn->real_escape_string($d['trailerUrl']??'');
    $cert=$conn->real_escape_string($d['certificate']??'PG');
    $rdate=$d['releaseDate']??'';
    $rdateVal=$rdate?"'$rdate'":'NULL';
    $sql="INSERT INTO movies (title,release_year,release_date,duration_min,language,director_id,status,box_office,description,trailer_url,certificate)
          VALUES ('$title',$year,$rdateVal,$dur,'$lang',$dirId,'$status',$box,'$desc','$trailer','$cert')";
    if($conn->query($sql)){
        $mid=$conn->insert_id;
        if(!empty($d['genreIds']))foreach($d['genreIds'] as $gid){$gid=intval($gid);$conn->query("INSERT IGNORE INTO movie_genres VALUES($mid,$gid)");}
        echo json_encode(['success'=>true,'movieId'=>$mid]);
    } else echo json_encode(['success'=>false,'error'=>$conn->error]);
    break;

case 'update':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['movieId']);
    $title=$conn->real_escape_string($d['title']);
    $year=intval($d['releaseYear']);
    $dur=intval($d['durationMin']);
    $lang=$conn->real_escape_string($d['language']??'English');
    $dirId=intval($d['directorId'])?:'NULL';
    $status=$conn->real_escape_string($d['status']??'Released');
    $box=intval($d['boxOffice']??0);
    $desc=$conn->real_escape_string($d['description']??'');
    $trailer=$conn->real_escape_string($d['trailerUrl']??'');
    $cert=$conn->real_escape_string($d['certificate']??'PG');
    $sql="UPDATE movies SET title='$title',release_year=$year,duration_min=$dur,language='$lang',director_id=$dirId,status='$status',box_office=$box,description='$desc',trailer_url='$trailer',certificate='$cert' WHERE movie_id=$id";
    if($conn->query($sql)){
        $conn->query("DELETE FROM movie_genres WHERE movie_id=$id");
        if(!empty($d['genreIds']))foreach($d['genreIds'] as $gid){$gid=intval($gid);$conn->query("INSERT IGNORE INTO movie_genres VALUES($id,$gid)");}
        echo json_encode(['success'=>true]);
    } else echo json_encode(['success'=>false,'error'=>$conn->error]);
    break;

case 'delete':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['movieId']);
    $pr=$conn->query("SELECT poster FROM movies WHERE movie_id=$id")->fetch_assoc();
    if($pr&&$pr['poster']){$fp=$_SERVER['DOCUMENT_ROOT'].$pr['poster'];if(file_exists($fp))unlink($fp);}
    echo json_encode(['success'=>$conn->query("DELETE FROM movies WHERE movie_id=$id")]); break;

case 'archive':
    $d=json_decode(file_get_contents('php://input'),true);
    echo json_encode(['success'=>$conn->query("UPDATE movies SET status='Archived' WHERE movie_id=".intval($d['movieId']))]); break;

// ── GENRES ───────────────────────────────────────────────────
case 'genres':
    $r=$conn->query("SELECT * FROM genres ORDER BY name");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

// ── DIRECTORS ────────────────────────────────────────────────
case 'directors':
    $r=$conn->query("SELECT * FROM directors ORDER BY name");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'addDirector':
    $d=json_decode(file_get_contents('php://input'),true);
    $name=$conn->real_escape_string($d['name']);
    $nat=$conn->real_escape_string($d['nationality']??'');
    $by=intval($d['birthYear']??0);
    $bio=$conn->real_escape_string($d['bio']??'');
    $sql="INSERT INTO directors (name,nationality,birth_year,bio) VALUES ('$name','$nat',".($by?$by:'NULL').",'$bio')";
    if($conn->query($sql))echo json_encode(['success'=>true,'directorId'=>$conn->insert_id,'name'=>$name]);
    else echo json_encode(['success'=>false,'error'=>$conn->error]);
    break;

// ── RATINGS ──────────────────────────────────────────────────
case 'ratings':
    $id=intval($_GET['id']);
    $r=$conn->query("SELECT r.*,u.username FROM ratings r LEFT JOIN users u ON r.user_id=u.user_id WHERE r.movie_id=$id ORDER BY r.rated_at DESC");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'addRating':
    $d=json_decode(file_get_contents('php://input'),true);
    $mid=intval($d['movieId']);
    $rev=$conn->real_escape_string($d['reviewer']);
    $sc=floatval($d['score']);
    $txt=$conn->real_escape_string($d['reviewText']??'');
    $uid=userId();
    echo json_encode(['success'=>$conn->query("INSERT INTO ratings (movie_id,user_id,reviewer,score,review_text) VALUES ($mid,$uid,'$rev',$sc,'$txt')")]); break;

case 'deleteRating':
    $d=json_decode(file_get_contents('php://input'),true);
    echo json_encode(['success'=>$conn->query("DELETE FROM ratings WHERE rating_id=".intval($d['ratingId']))]); break;

// ── BOX OFFICE & CHARTS ──────────────────────────────────────
case 'topBox':
    $r=$conn->query("SELECT * FROM v_movie_summary ORDER BY box_office DESC LIMIT 10");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'genreStats':
    $r=$conn->query("SELECT g.name,COUNT(mg.movie_id) count,ROUND(AVG(m.avg_rating),1) avg_r FROM genres g LEFT JOIN movie_genres mg ON g.genre_id=mg.genre_id LEFT JOIN movies m ON mg.movie_id=m.movie_id GROUP BY g.genre_id ORDER BY count DESC");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'yearlyBox':
    $r=$conn->query("SELECT release_year,SUM(box_office) total FROM movies WHERE box_office>0 GROUP BY release_year ORDER BY release_year");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'trending':
    $r=$conn->query("SELECT * FROM v_trending");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

// ── BOOKINGS ─────────────────────────────────────────────────
case 'allBookings':
    $r=$conn->query("SELECT * FROM v_booking_summary ORDER BY booked_at DESC LIMIT 100");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

// ── SHOWTIMES ────────────────────────────────────────────────
case 'showtimes':
    $mid=intval($_GET['movieId']??0);
    $sql="SELECT s.*,c.name AS cinema_name,c.location,m.title FROM showtimes s JOIN cinemas c ON s.cinema_id=c.cinema_id JOIN movies m ON s.movie_id=m.movie_id";
    if($mid)$sql.=" WHERE s.movie_id=$mid";
    $sql.=" ORDER BY s.show_date,s.show_time";
    $r=$conn->query($sql);$rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'addShowtime':
    $d=json_decode(file_get_contents('php://input'),true);
    $mid=intval($d['movieId']);$cid=intval($d['cinemaId']);
    $date=$conn->real_escape_string($d['showDate']);
    $time=$conn->real_escape_string($d['showTime']);
    $seats=intval($d['seats']??100);
    $pn=floatval($d['priceNormal']??150);
    $pv=floatval($d['priceVip']??300);
    $pp=floatval($d['pricePremium']??500);
    $sql="INSERT INTO showtimes (movie_id,cinema_id,show_date,show_time,seats_total,seats_available,price_normal,price_vip,price_premium) VALUES ($mid,$cid,'$date','$time',$seats,$seats,$pn,$pv,$pp)";
    echo json_encode(['success'=>$conn->query($sql)]); break;

case 'deleteShowtime':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['showtimeId']);
    $check=$conn->query("SELECT COUNT(*) c FROM bookings WHERE showtime_id=$id AND status='Confirmed'")->fetch_assoc()['c'];
    if($check>0){echo json_encode(['success'=>false,'error'=>'Cannot delete — has confirmed bookings']);break;}
    echo json_encode(['success'=>$conn->query("DELETE FROM showtimes WHERE showtime_id=$id")]); break;

case 'toggleShowtime':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['showtimeId']);
    $cur=$conn->query("SELECT status FROM showtimes WHERE showtime_id=$id")->fetch_assoc()['status'];
    $new=$cur==='Active'?'Inactive':'Active';
    echo json_encode(['success'=>$conn->query("UPDATE showtimes SET status='$new' WHERE showtime_id=$id"),'newStatus'=>$new]); break;

// ── CINEMAS ──────────────────────────────────────────────────
case 'cinemas':
    $r=$conn->query("SELECT * FROM cinemas ORDER BY name");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'addCinema':
    $d=json_decode(file_get_contents('php://input'),true);
    $name=$conn->real_escape_string($d['name']);
    $loc=$conn->real_escape_string($d['location']??'');
    $seats=intval($d['seats']??100);
    echo json_encode(['success'=>$conn->query("INSERT INTO cinemas (name,location,total_seats) VALUES ('$name','$loc',$seats)")]); break;

case 'deleteCinema':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['cinemaId']);
    $check=$conn->query("SELECT COUNT(*) c FROM showtimes WHERE cinema_id=$id")->fetch_assoc()['c'];
    if($check>0){echo json_encode(['success'=>false,'error'=>'Cannot delete — delete its showtimes first']);break;}
    echo json_encode(['success'=>$conn->query("DELETE FROM cinemas WHERE cinema_id=$id")]); break;

// ── USERS ────────────────────────────────────────────────────
case 'users':
    $r=$conn->query("SELECT user_id,username,email,role,is_active,created_at FROM users ORDER BY created_at DESC");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

// ── LEADERBOARD ──────────────────────────────────────────────
case 'leaderboard':
    $r=$conn->query("SELECT * FROM v_leaderboard LIMIT 10");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

// ── POLLS ────────────────────────────────────────────────────
case 'polls':
    $r=$conn->query("SELECT p.*,u.username AS by_name FROM polls p LEFT JOIN users u ON p.created_by=u.user_id ORDER BY p.created_at DESC");
    $rows=[];
    while($row=$r->fetch_assoc()){
        $opts=$conn->query("SELECT po.*,m.title AS mt FROM poll_options po LEFT JOIN movies m ON po.movie_id=m.movie_id WHERE po.poll_id={$row['poll_id']}");
        $row['options']=[];while($o=$opts->fetch_assoc())$row['options'][]=$o;
        $rows[]=$row;
    }
    echo json_encode($rows); break;

case 'addPoll':
    $d=json_decode(file_get_contents('php://input'),true);
    $q=$conn->real_escape_string($d['question']);
    $uid=userId();
    $conn->query("INSERT INTO polls (question,created_by) VALUES ('$q',$uid)");
    $pid=$conn->insert_id;
    foreach($d['options'] as $opt){
        $otxt=$conn->real_escape_string($opt['text']);
        $omid=intval($opt['movieId']??0)?:'NULL';
        $conn->query("INSERT INTO poll_options (poll_id,movie_id,option_text) VALUES ($pid,$omid,'$otxt')");
    }
    echo json_encode(['success'=>true]); break;

// ── NEWS ─────────────────────────────────────────────────────
case 'news':
    $r=$conn->query("SELECT n.*,m.title AS movie_title,u.username FROM news_feed n LEFT JOIN movies m ON n.movie_id=m.movie_id LEFT JOIN users u ON n.posted_by=u.user_id ORDER BY n.posted_at DESC");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'addNews':
    $d=json_decode(file_get_contents('php://input'),true);
    $title=$conn->real_escape_string($d['title']);
    $content=$conn->real_escape_string($d['content']??'');
    $mid=intval($d['movieId']??0)?:'NULL';
    $uid=userId();
    echo json_encode(['success'=>$conn->query("INSERT INTO news_feed (movie_id,title,content,posted_by) VALUES ($mid,'$title','$content',$uid)")]); break;

// ── AUDIT LOG ────────────────────────────────────────────────
case 'auditLog':
    $r=$conn->query("SELECT * FROM audit_log ORDER BY changed_at DESC LIMIT 100");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

// ── COMPARE ──────────────────────────────────────────────────
case 'compareMovies':
    $id1=intval($_GET['id1']);$id2=intval($_GET['id2']);
    $m1=$conn->query("SELECT * FROM v_movie_summary WHERE movie_id=$id1")->fetch_assoc();
    $m2=$conn->query("SELECT * FROM v_movie_summary WHERE movie_id=$id2")->fetch_assoc();
    echo json_encode(['movie1'=>$m1,'movie2'=>$m2]); break;

// ── ACTORS ───────────────────────────────────────────────────
case 'actors':
    $r=$conn->query("SELECT a.*,COUNT(DISTINCT ma.movie_id) AS movie_count,COUNT(DISTINCT sa.series_id) AS series_count FROM actors a LEFT JOIN movie_actors ma ON a.actor_id=ma.actor_id LEFT JOIN series_actors sa ON a.actor_id=sa.actor_id GROUP BY a.actor_id ORDER BY a.name");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'addActor':
    $d=json_decode(file_get_contents('php://input'),true);
    $name=$conn->real_escape_string($d['name']);
    $nat=$conn->real_escape_string($d['nationality']??'');
    $by=intval($d['birthYear']??0);
    $bio=$conn->real_escape_string($d['bio']??'');
    $sql="INSERT INTO actors (name,nationality,birth_year,bio) VALUES ('$name','$nat',".($by?$by:'NULL').",'$bio')";
    if($conn->query($sql))echo json_encode(['success'=>true,'actorId'=>$conn->insert_id]);
    else echo json_encode(['success'=>false,'error'=>$conn->error]);
    break;

case 'updateActor':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['actorId']);
    $name=$conn->real_escape_string($d['name']);
    $nat=$conn->real_escape_string($d['nationality']??'');
    $by=intval($d['birthYear']??0);
    $bio=$conn->real_escape_string($d['bio']??'');
    echo json_encode(['success'=>$conn->query("UPDATE actors SET name='$name',nationality='$nat',birth_year=".($by?$by:'NULL').",bio='$bio' WHERE actor_id=$id")]); break;

case 'deleteActor':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['actorId']);
    $conn->query("DELETE FROM movie_actors WHERE actor_id=$id");
    $conn->query("DELETE FROM series_actors WHERE actor_id=$id");
    $pr=$conn->query("SELECT photo FROM actors WHERE actor_id=$id")->fetch_assoc();
    if($pr&&$pr['photo']){$fp=$_SERVER['DOCUMENT_ROOT'].$pr['photo'];if(file_exists($fp))unlink($fp);}
    echo json_encode(['success'=>$conn->query("DELETE FROM actors WHERE actor_id=$id")]); break;

case 'assignActor':
    $d=json_decode(file_get_contents('php://input'),true);
    $aid=intval($d['actorId']);
    $mid=intval($d['movieId']);
    $role=$conn->real_escape_string($d['roleName']??'');
    $check=$conn->query("SELECT id FROM movie_actors WHERE actor_id=$aid AND movie_id=$mid")->num_rows;
    if($check>0){echo json_encode(['success'=>false,'error'=>'Actor already assigned to this movie']);break;}
    echo json_encode(['success'=>$conn->query("INSERT INTO movie_actors (actor_id,movie_id,role_name) VALUES ($aid,$mid,'$role')")]); break;

case 'assignActorSeries':
    $d=json_decode(file_get_contents('php://input'),true);
    $aid=intval($d['actorId']);
    $sid=intval($d['seriesId']);
    $role=$conn->real_escape_string($d['roleName']??'');
    $check=$conn->query("SELECT id FROM series_actors WHERE actor_id=$aid AND series_id=$sid")->num_rows;
    if($check>0){echo json_encode(['success'=>false,'error'=>'Actor already assigned to this series']);break;}
    echo json_encode(['success'=>$conn->query("INSERT INTO series_actors (actor_id,series_id,role_name) VALUES ($aid,$sid,'$role')")]); break;

// ── SERIES ───────────────────────────────────────────────────
case 'seriesList':
    $r=$conn->query("SELECT * FROM v_series_summary ORDER BY start_year DESC");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'addSeries':
    $d=json_decode(file_get_contents('php://input'),true);
    $title=$conn->real_escape_string($d['title']);
    $sy=intval($d['startYear'])?intval($d['startYear']):'NULL';
    $ey=intval($d['endYear'])?intval($d['endYear']):'NULL';
    $lang=$conn->real_escape_string($d['language']??'English');
    $cert=$conn->real_escape_string($d['certificate']??'PG');
    $status=$conn->real_escape_string($d['status']??'Ongoing');
    $trailer=$conn->real_escape_string($d['trailerUrl']??'');
    $desc=$conn->real_escape_string($d['description']??'');
    $sql="INSERT INTO series (title,start_year,end_year,language,certificate,status,trailer_url,description) VALUES ('$title',$sy,$ey,'$lang','$cert','$status','$trailer','$desc')";
    if($conn->query($sql)){
        $sid=$conn->insert_id;
        if(!empty($d['genreIds']))foreach($d['genreIds'] as $gid){$gid=intval($gid);$conn->query("INSERT IGNORE INTO series_genres VALUES($sid,$gid)");}
        echo json_encode(['success'=>true,'seriesId'=>$sid]);
    } else echo json_encode(['success'=>false,'error'=>$conn->error]);
    break;

case 'updateSeries':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['seriesId']);
    $title=$conn->real_escape_string($d['title']);
    $sy=intval($d['startYear'])?intval($d['startYear']):'NULL';
    $ey=intval($d['endYear'])?intval($d['endYear']):'NULL';
    $lang=$conn->real_escape_string($d['language']??'English');
    $cert=$conn->real_escape_string($d['certificate']??'PG');
    $status=$conn->real_escape_string($d['status']??'Ongoing');
    $trailer=$conn->real_escape_string($d['trailerUrl']??'');
    $desc=$conn->real_escape_string($d['description']??'');
    $sql="UPDATE series SET title='$title',start_year=$sy,end_year=$ey,language='$lang',certificate='$cert',status='$status',trailer_url='$trailer',description='$desc' WHERE series_id=$id";
    if($conn->query($sql)){
        $conn->query("DELETE FROM series_genres WHERE series_id=$id");
        if(!empty($d['genreIds']))foreach($d['genreIds'] as $gid){$gid=intval($gid);$conn->query("INSERT IGNORE INTO series_genres VALUES($id,$gid)");}
        echo json_encode(['success'=>true]);
    } else echo json_encode(['success'=>false,'error'=>$conn->error]);
    break;

case 'deleteSeries':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['seriesId']);
    $pr=$conn->query("SELECT poster FROM series WHERE series_id=$id")->fetch_assoc();
    if($pr&&$pr['poster']){$fp=$_SERVER['DOCUMENT_ROOT'].$pr['poster'];if(file_exists($fp))unlink($fp);}
    echo json_encode(['success'=>$conn->query("DELETE FROM series WHERE series_id=$id")]); break;

// ── EPISODES ─────────────────────────────────────────────────
case 'episodes':
    $sid=intval($_GET['seriesId']??0);
    $r=$conn->query("SELECT * FROM series_episodes WHERE series_id=$sid ORDER BY season,episode_no");
    $rows=[];while($row=$r->fetch_assoc())$rows[]=$row;
    echo json_encode($rows); break;

case 'addEpisode':
    $d=json_decode(file_get_contents('php://input'),true);
    $sid=intval($d['seriesId']);
    $sn=intval($d['season']);
    $en=intval($d['episodeNo']);
    $title=$conn->real_escape_string($d['title']??'');
    $dur=intval($d['durationMin']??45);
    $adate=$d['airDate']??'';
    $adateVal=$adate?"'$adate'":'NULL';
    $desc=$conn->real_escape_string($d['description']??'');
    if(!$sid||!$sn||!$en){echo json_encode(['success'=>false,'error'=>'Series, Season and Episode # required']);break;}
    echo json_encode(['success'=>$conn->query("INSERT INTO series_episodes (series_id,season,episode_no,title,duration_min,air_date,description) VALUES ($sid,$sn,$en,'$title',$dur,$adateVal,'$desc')")]); break;

case 'updateEpisode':
    $d=json_decode(file_get_contents('php://input'),true);
    $id=intval($d['episodeId']);
    $sn=intval($d['season']);
    $en=intval($d['episodeNo']);
    $title=$conn->real_escape_string($d['title']??'');
    $dur=intval($d['durationMin']??45);
    $adate=$d['airDate']??'';
    $adateVal=$adate?"'$adate'":'NULL';
    $desc=$conn->real_escape_string($d['description']??'');
    echo json_encode(['success'=>$conn->query("UPDATE series_episodes SET season=$sn,episode_no=$en,title='$title',duration_min=$dur,air_date=$adateVal,description='$desc' WHERE episode_id=$id")]); break;

case 'deleteEpisode':
    $d=json_decode(file_get_contents('php://input'),true);
    echo json_encode(['success'=>$conn->query("DELETE FROM series_episodes WHERE episode_id=".intval($d['episodeId']))]); break;

default:
    echo json_encode(['error'=>'Unknown action']);
}
$conn->close();
?>

<?php
require_once __DIR__.'/../includes/functions.php';
$admin=require_admit();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$movie=[
    'title'=>'',
    'type'=>'Movie',
    'genre_id'=>'',
    'country_id'=>'',
    'release_year'=>'',
    'duration'=>'',
    'image_url'=>'',
    'description'=>'',
    'is_hot'=>0,
    'video_url'=>''
];
$errors=[];
if($id){
    $result=movie_query('WHERE m.id=?',[$id]);
    $movie=$result[0]??null;
    if(!$movie){
        http_response_code(404);
        exit('Film not found.');
    }
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
    $movie=[
        'title'=>trim($_POST['title']??''),
        'type'=>$_POST['type']??'',
        'genre_id'=>(int)($_POST['genre_id']??0),
        'country_id'=>(int)($_POST['country_id']??0),
        'release_year'=>(int)($_POST['release_year']??0),
        'duration'=>(int)($_POST['duration']??0),
        'image_url'=>trim($_POST['image_url']??''),
        'description'=>trim($_POST['description']??''),
        'is_hot'=>isset($_POST['is_hot'])?1:0,
        'video_url'=>trim($_POST['video_url']??'')
    ];
    if(strlen($movie['title'])<1)$errors[]='A title is required.';
    if(!in_array($movie['type'],['Movie','Series','Music Video'],true))$errors[]='Invalid format.';
    if(!$movie['genre_id']||!$movie['country_id'])$errors[]='Choose a genre and country.';
    if($movie['release_year']<1888||$movie['release_year']>2100)$errors[]='Invalid release year.';
    if($movie['duration']<1)$errors[]='Duration must be greater than zero.';
    if(!filter_var($movie['image_url'],FILTER_VALIDATE_URL) && !str_starts_with($movie['image_url'], '/COMP1841/cw/'))$errors[]='Enter a valid image URL.';
    if($movie['video_url']!==''&&!preg_match('#^(https?://[^\s]+|/COMP1841/cw/[A-Za-z0-9_\-./]+)$#',$movie['video_url']))$errors[]='Video URL must be an https URL or a local path inside /COMP1841/cw/ (e.g. /COMP1841/cw/assets/videos/money-money-money.mp4).';
    if(strlen($movie['description'])<10)$errors[]='Description needs at least 10 characters.';
    if(!$errors){
        if($id){
            $sql='UPDATE movies SET title=?,type=?,genre_id=?,country_id=?,release_year=?,duration=?,image_url=?,description=?,is_hot=?,video_url=? WHERE id=?';
            $values=[...array_values($movie),$id];
        }else{
            $sql='INSERT INTO movies (title,type,genre_id,country_id,release_year,duration,image_url,description,is_hot,video_url) VALUES (?,?,?,?,?,?,?,?,?,?)';
            $values=array_values($movie);
        }
        db()->prepare($sql)->execute($values);
        flash('notice',$id?'Film updated.':'New film added.');
        redirect('admin/movies.php');
    }
}
$genres=all_options('genres');
$countries=all_options('countries');
$pageTitle=($id?'Edit':'Add').' film | TU';
require __DIR__.'/../templates/header.php';
?>
<div class="admin-bar">
    <span>TU Movie admin</span>
    <a href="<?= url('admin/movies.php') ?>">← Film list</a>
</div>
<section class="form-wrap">
    <span class="eyebrow">Movie editor</span>
    <h1><?= $id?'Edit film':'Add a new film' ?></h1>
    <?php foreach($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>
    <form method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <?php if($id): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <?php endif; ?>
        <label for="title">Title</label>
        <input id="title" name="title" required value="<?= e($movie['title']) ?>">
        <label for="type">Format</label>
        <select id="type" name="type">
            <option <?= $movie['type']==='Movie'?'selected':'' ?>>Movie</option>
            <option <?= $movie['type']==='Series'?'selected':'' ?>>Series</option>
            <option <?= $movie['type']==='Music Video'?'selected':'' ?>>Music Video</option>
        </select>
        <label for="genre_id">Genre</label>
        <select id="genre_id" name="genre_id" required>
            <option value="">Choose a genre</option>
            <?php foreach($genres as $g): ?>
            <option value="<?= $g['id'] ?>" <?= (int)$movie['genre_id']===$g['id']?'selected':'' ?>><?= e($g['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="country_id">Country</label>
        <select id="country_id" name="country_id" required>
            <option value="">Choose a country</option>
            <?php foreach($countries as $c): ?>
            <option value="<?= $c['id'] ?>" <?= (int)$movie['country_id']===$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="release_year">Release year</label>
        <input id="release_year" name="release_year" type="number" min="1888" max="2100" required value="<?= e((string)$movie['release_year']) ?>">
        <label for="duration">Duration (minutes)</label>
        <input id="duration" name="duration" type="number" min="1" required value="<?= e((string)$movie['duration']) ?>">
        <label for="image_url">Poster image URL</label>
        <input id="image_url" name="image_url" type="url" required value="<?= e($movie['image_url']) ?>">
        <label for="video_url">Video URL (optional)</label>
        <input id="video_url" name="video_url" type="text" placeholder="/COMP1841/cw/assets/videos/money-money-money.mp4" value="<?= e($movie['video_url'] ?? '') ?>">
        <p class="meta" style="margin-top:6px">Paste a local file path inside /COMP1841/cw/ or an https URL. Entries with a video appear as the featured video hero on the homepage and get a video player on their page.</p>
        <label for="description">Description</label>
        <textarea id="description" name="description" required><?= e($movie['description']) ?></textarea>
        <label><input style="width:auto" type="checkbox" name="is_hot" <?= $movie['is_hot']?'checked':'' ?>> Mark as trending</label>
        <button class="button" type="submit">Save film →</button>
    </form>
</section>
<?php require __DIR__.'/../templates/footer.php'; ?>

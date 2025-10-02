<?php
require '../config.php';
if (!is_logged_in() || is_admin()) redirect('../login.php');
$errors=[];
$success='';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_type = trim($_POST['item_type'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $lat = isset($_POST['lat']) ? floatval($_POST['lat']) : null;
    $lng = isset($_POST['lng']) ? floatval($_POST['lng']) : null;

    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','webp'];
        if(!in_array(strtolower($ext), $allowed)) $errors[] = 'ไฟล์รูปไม่รองรับ';
        if ($_FILES['image']['size'] > 5*1024*1024) $errors[] = 'ขนาดไฟล์เกิน 5MB';
        if (empty($errors)) {
            $fname = 'uploads/'.time().'_'.bin2hex(random_bytes(6)).'.'.$ext;
            if (!is_dir('../uploads')) mkdir('../uploads', 0755, true);
            if (!move_uploaded_file($_FILES['image']['tmp_name'], '../'.$fname)) $errors[] = 'อัพโหลดไฟล์ล้มเหลว';
            else $image_path = $fname;
        }
    }

    if (empty($item_type)) $errors[] = 'กรุณาระบุประเภทของเก่า';

    if (empty($errors)) {
        $ins = $pdo->prepare("INSERT INTO pickup_requests (user_id,item_type,image_path,latitude,longitude,message) VALUES (?,?,?,?,?,?)");
        $ins->execute([$_SESSION['user_id'],$item_type,$image_path,$lat,$lng,$message]);
        $success = "ส่งคำขอเรียบร้อยแล้ว";
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Request Pickup</title>
<link rel="stylesheet" href="../assets/style.css">
<meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>
<div class="container">
  <a href="dashboard.php" class="small">← กลับ</a>
  <h2>แบบฟอร์มขอรับของเก่า</h2>

  <?php if($success) echo "<div class='card' style='border-left:4px solid var(--green)'>".$success."</div>"; ?>
  <?php if(!empty($errors)) foreach($errors as $e) echo "<div class='card' style='border-left:4px solid #f55;'>".htmlspecialchars($e)."</div>"; ?>

  <form method="post" enctype="multipart/form-data">
    <label>ประเภทของเก่า (ตัวอย่าง: เหล็ก, พลาสติก, กระดาษ)</label>
    <input class="input" name="item_type" required>

    <label>ถ่ายรูปของเก่า</label>
    <input type="file" name="image" accept="image/*" class="input">

    <label>ข้อความเพิ่มเติม / ถาม admin</label>
    <textarea name="message" class="input" rows="3"></textarea>

    <label>ตำแหน่งบ้าน (ปักหมุดบนแผนที่)</label>
    <div id="map" style="height:350px" class="card"></div>
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng">

    <button class="btn" type="submit">ส่งคำขอ</button>
  </form>
</div>

<script>
  const GOOGLE_MAPS_API_KEY = 'YOUR_GOOGLE_MAPS_API_KEY';
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&libraries=places"></script>
<script>
let map, marker;
function initMap(){
  const defaultPos = { lat: 13.7563, lng: 100.5018 };
  map = new google.maps.Map(document.getElementById('map'), { center: defaultPos, zoom: 12 });

  if (navigator.geolocation){
    navigator.geolocation.getCurrentPosition((pos)=>{
      const p = { lat: pos.coords.latitude, lng: pos.coords.longitude };
      map.setCenter(p); map.setZoom(15);
      placeMarker(p);
    }, ()=>{});
  }

  map.addListener('click', (e)=>{
    placeMarker(e.latLng);
  });
}
function placeMarker(location){
  if(marker) marker.setMap(null);
  marker = new google.maps.Marker({ position: location, map: map, draggable: true });
  document.getElementById('lat').value = location.lat();
  document.getElementById('lng').value = location.lng();
  marker.addListener('dragend', function(){
    document.getElementById('lat').value = marker.getPosition().lat();
    document.getElementById('lng').value = marker.getPosition().lng();
  });
}
window.initMap = initMap;
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap" async defer></script>
</body></html>

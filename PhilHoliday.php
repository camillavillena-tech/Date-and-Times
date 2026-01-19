
<?php include 'head.php';?>

<?php
date_default_timezone_set('Asia/Manila');



//holidays
$nationalholidays = [
["name" => "New Year's Day", "date"=>  "2026-01-01",  "img" => "img/ny.gif"],
  ["name" => "Maundy Thursday", "date" => "2026-04-02",  "img" => "img/mt.jpg"],
["name" => "Good Friday", "date" => "2026-04-03",  "img" => "img/gf.jpg"],
  ["name" => "Araw ng Kagitingan", "date" => "2026-04-09", "img" => "img/ag.jpg"],
["name" => "Labor Day", "date" => "2026-05-01", "img" => "img/lb.jpg"],
["name" => "Independence Day", "date" => "2026-06-12", "img" => "img/id.jpg"],
["name" => "National Heroes Day", "date" => "2026-08-31", "img" => "img/nh.jpg"],
["name" => "Bonifacio Day", "date" => "2026-11-30",  "img" => "img/bd.jpg"],
["name" => "Christmas Day", "date" => "2026-12-25", "img" => "img/cd.jpg"],
["name" => "Rizal Day", "date" => "2026-12-30", "img" => "img/rd.jpg"]
];
$pampangaholiday = [
["name" => "Mabalacat City Charter Day", "date"=>  "2026-02-02",  "img" => "img/mc.jpg"],
["name" => "Bacolor Day", "date" => "2026-02-10", "img" => "img/bc.jpg"],
["name" => "Jose Abad Santos Day ", "date" => "2026-05-07",  "img" => "img/jas.jpg"],
["name" => "Pinatubo Memorial Day", "date" => "2026-06-15",  "img" => "img/mp.avif"],
["name" => "Pampanga Day ", "date" => "2026-12-11",  "img" => "img/pamp.jpg"]
];
?>


<main class="head">
  <div class ="title"> <h1>PHILIPPINE HOLIDAYS 2026</h1>
  </div>
  <div class = "date">
    Current Time: <?php echo date("F d Y h:i a");?>
  </div>

<h1>National Holiday</h1>
<div class ="grid">
        <?php foreach ($nationalholidays as $nh): ?>
            <div class="card">
                <img src="<?php echo $nh['img']; ?>" alt="Holiday">
                  <p class="holiday-name"><?php echo $nh['name']; ?></p>
                <div class="card-body">
                    <div class="holiday-date">
                        <?php echo date('F d, Y', strtotime($nh['date'])); ?>
                    </div>


                </div>
            </div>
        <?php endforeach; ?>
    </div>

<h1>Local Holiday</h1>
        <div class ="grid">
        <?php foreach ($pampangaholiday as $ph): ?>
            <div class="card">
                <img src="<?php echo $ph['img']; ?>" alt="Holiday">
                <p class="holiday-name"><?php echo $ph['name']; ?></p>

                <div class="card-body">
                    <div class="holiday-date">
                        <?php echo date('F d, Y', strtotime($ph['date'])); ?>
                    </div>
                    
                </div>
            </div>
        <?php endforeach; ?>
        </div>
<?php include 'footer.php';?>
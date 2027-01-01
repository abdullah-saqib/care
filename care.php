<link rel="stylesheet" href="style.css">
<head>
    <meta charset="UTF-8">
    <title>Therapists</title>
    <link rel="stylesheet" href="care.css?v=3">
</head>
<?php
$therapists = [
    [
        'name' => 'Emily (Emmy) Carter, SWT (Ohio), Social Work Trainee',
        'pronouns' => '',
        'bio' => 'Emily Carter, MSW student, offers compassionate support for chi...',
        'image' => 'https://placehold.co/320x380?text=Emily',
        'accepting' => true
    ],
    [
        'name' => 'Hannah Brooks, MSW, LSW (Ohio), Therapist',
        'pronouns' => '',
        'bio' => 'Hannah Brooks is a therapist who offers supportive counseling for anxiety, life transitions,...',
        'image' => 'https://placehold.co/320x380?text=Hannah',
        'accepting' => true
    ],
    [
        'name' => 'Olivia Bennett, LPC (Ohio), Therapist',
        'pronouns' => 'She/Her/Hers',
        'bio' => 'Olivia Bennett is a therapist specializing in client-centered therapy for neurodivergent individuals...',
        'image' => 'https://placehold.co/320x380?text=Olivia',
        'accepting' => false
    ],
    [
        'name' => 'Megan Foster, LPC (Ohio), Therapist',
        'pronouns' => '',
        'bio' => 'Megan Foster, therapist in Cincinnati, OH, helps adults with trauma, anxiety, d...',
        'image' => 'https://placehold.co/320x380?text=Megan',
        'accepting' => true
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Therapists</title>
    <link rel="stylesheet" href="care.css">
</head>
<body>

<div class="cards">

 <?php 
 foreach($therapists as $therapist){?>
    <div class="card">
        <img src="<?php echo $therapist['image'] ?>">
         <?php if($therapist['accepting']){
         echo '<div class="badge"> Accepting New Clients</div>';
        }else {
            echo '<div class="badge closed"> Not Accepting New Clients</div>';
        } ?>
        <div class="content">
            <h3><?php echo $therapist['name'] ?></h3>
            <?php
            if($therapist['pronouns']){     
                echo '<p><strong><em>' . $therapist['pronouns'] . '</em></strong></p>';
            }?>
            <p><?php echo $therapist['bio'] ?><a href="#">(Read More)</a></p>
        </div>
        <?php
        if($therapist['accepting']){
            echo '<a href="#" class="btn">Schedule Now</a>';
        }else{
        echo '<a href="#" class="btn waitlist">' . (strlen($therapist['name']) > 10 ? '' : '123') . ' Waitlist</a>';         }?>
    </div>
 <?php } ?>
</div>

</body>
</html>
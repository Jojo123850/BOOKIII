<?php 
    include 'header.php';
    require 'data/hebergement.php';

    $id = $_GET['id'] ?? 0 ;

    $hebergement = $hebergements[$id] ?? null;

    if($hebergement === null){
        echo "Hebergement non trouvé";
        exit;
    };
?>


<main>
<section id="detailvignettes">
    <img src="<?= htmlspecialchars($hebergement["img"]) ?>" 
     alt="<?= htmlspecialchars($hebergement["title"]) ?>">
    <article>
        <h1><?= htmlspecialchars($hebergement["title"]) ?></h1>
        <p class="description"><?= htmlspecialchars($hebergement["descr"]) ?></p>
        <?php
        if(isset($hebergement["rating"])){
            echo '<div class="rating">';
            for($i = 1; $i <= 5; $i++){
                if($i <= $hebergement["rating"]){
                    echo '<i class="fa-solid fa-star"></i>';
                } else {
                    echo '<i class="fa-solid fa-star empty"></i>';
                }}
                echo '</div>';};
        ?>
        </article>
       </section>
    </main>

<?php include 'footer.php';?>
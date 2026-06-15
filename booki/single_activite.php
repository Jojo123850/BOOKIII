<?php 
    include 'header.php';
    require 'data/activite.php';

    $id = $_GET['id'] ?? 0 ;

    $activite = $activites[$id] ?? null;

    if($activite === null){
        echo "Activites non trouvé";
        exit;
    };
?>

    <main>
       <section id="detailvignettes">
         <img src="<?= htmlspecialchars($activite["img"]) ?>" 
         alt="<?= htmlspecialchars($activite["title"]) ?>">
        <article>
             <h1><?= htmlspecialchars($activite["title"]) ?></h1>
            <p class="prixhebergement">le prix est ...</p>
            <p class="description">mettre la description/lorem ici</p>
        </article>
       </section>
    </main>

    <?php include 'footer.php';?>
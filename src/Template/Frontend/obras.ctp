<section class="portada-obras">
    <div class="container">
        <h1>Archivo de Poemas</h1>
        <h2>manuscritos y mecanografiados de Carmen Soler</h2>
    </div>
</section>
<?php $x = 0; ?>
<section class="previews">
    <div class="container-fluid">
        <div id="slider-controls">
            <button id="prev">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button id="next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        <div class="slider">            
            <div class="slider-item">                
                <div class="row">
                    <div class="col-md-4">
                <?php foreach ($poems as $key => $item): ?>                
                        <article>
                            <figure class="poem">
                                <img src="/poemas/preview/<?=$item->image?>" alt="">
                                <figcaption>
                                    <div>
                                        <h2><?=$item->title_clear?></h2>
                                        <a href="/obras/<?=$item->slug?>" class="btn">
                                            Ver Ficha
                                        </a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                    <?php
                        if (($key % 6 == 0) and ($key > 0)):
                            $x++;
                    ?>
                    </div>
                        
                        <?php if ($x % 3 == 0): ?>
                </div>                            
            </div>                            
            <div class="slider-item">                
                <div class="row">                                
                        <?php endif ?>

                        <?php if ($key + 1 < count($poems)): ?>
                        <div class="col-md-4">
                        <?php endif ?>
                    <?php endif ?>
                <?php endforeach ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
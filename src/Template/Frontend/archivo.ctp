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
            <?php foreach ($album as $page): $child = $page;?>
            <div class="slider-item">                
                <div class="row">
                    <?php foreach ($child as $column): $child2 = $column?>
                    <div class="col-md-4">
                        <?php foreach ($child2 as $item):?>
                        <article>
                            <figure class="poem">
                                <img src="<?=$this->url("/poemas/preview/{$item->image}")?>" alt="">
                                <figcaption>
                                    <div>
                                        <h2><?=$item->title_clear?></h2>
                                        <a href="<?=$this->url("/archivo/{$item->slug}")?>" class="btn">
                                            Ver Ficha
                                        </a>
                                    </div>
                                </figcaption>
                            </figure>
                        </article>
                        <?php endforeach ?>
                    </div>
                    <?php endforeach ?>
                </div>                            
            </div>                            
            <?php endforeach ?>
        </div>
    </div>
</section>
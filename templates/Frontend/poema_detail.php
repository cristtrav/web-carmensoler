<section class="obras-detail">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <figure class="poem">
                    <img src="<?=$this->url("/poemas/main/{$article->image}")?>" alt="<?=$article->title?>">
                    <figcaption>
                        <div>
                            <a href="<?=$this->url("/poemas/pdf/{$article->file}")?>" class="btn">
                                <i class="fas fa-download"></i> Descargar PDF
                            </a>
                        </div>
                    </figcaption>
                </figure>
            </div>
            <div class="col-md-5">
                <h1><?=$article->title?></h1>
                <section class="reference">
                    <h3>Datos de referencia:</h3>
                    <?=$article->reference?>
                </section>
            </div>
                
            <?php if (@$article->publishing): ?>
            <div class="col-12">
                <section class="publishing">
                    <h3>Publicaciones</h3>
                    <div>                        
                        <?=$article->publishing?>
                    </div>
                </section>
            </div>
            <?php endif ?>
        </div>
    </div>
</section>
<hr class="container">
<section class="obras-related">
    <div class="container">
        <div class="row">
            <div class="col-12">                
                <h3>Otros poemas del archivo</h3>
            </div>
        </div>
        <div class="row">
            <?php foreach ($related as $key => $item): ?>                
                <div class="col-lg-4">
                    <article>
                        <figure class="poem">
                            <img src="<?=$this->url("/poemas/preview/{$item->image}")?>" alt="<?=$item->title?>">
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
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>
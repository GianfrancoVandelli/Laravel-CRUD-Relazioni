<header>
    <div class="container mt-5 pt-5">
        <div class="row align-items-center mb-4">
            <div class="col-md-7">
                <div class="highlight-bar d-flex align-items-center px-4 py-3" style="background: #ffe066; border-radius: 4px;">
                    <span class="fw-bold fs-4">Uscite della settimana</span>
                    <span class="ms-auto fs-2" style="font-weight: bold;">&#x2794;</span>
                </div>
            </div>
            <div class="col-md-5">
                <h2 class="mb-0" style="font-style: italic; font-weight: 400;">Nuovi arrivi</h2>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <p class="lead">
                    Ogni settimana, su Starshop trovi tantissime novità selezionate tra le migliori uscite del momento nel mondo del fumetto,
                    dalle <a href="#" class="link-primary">Novità Manga</a>, alle <a href="#" class="link-primary">Novità Comics</a>,
                    fino alle <a href="#" class="link-primary">Novità dei Gadget</a> per veri fan. Dai nuovi volumi delle tue serie preferite ai Funko Pop più attesi,
                    passando per chicche rare da collezione, i nostri aggiornamenti settimanali sono imperdibili per ogni appassionato della cultura pop.
                    Dai uno sguardo alle <a href="#" class="link-primary">tutte le Novità nei fumetti</a> per non perderti le uscite più attese!
                </p>
            </div>
        </div>
        <section class="container" >
            <h2 class="text-center mb-5 title-offert">VideoGames e Manga in Offerta</h2>
            <div class="row">
                 <!--  Videogiochi          Abbiamo dato position relative per inserire il -30% nelle card  -->
                <div class="col-4 col-md-4">
                    <div class="card h-100 position-relative">
                    <img src="./mediamanga/cyberpunk.jpg" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">CyberPunk 2077</h5>
                        <p class="card-text">Un'avventura futuristica open-world con grafica mozzafiato.</p>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2 fs-6">-30%</span>
                    </div>
                    </div>
                </div>

                <div class="col-4 col-md-4">
                    <div class="card h-100 position-relative">
                    <img src="./mediamanga/needforspeed.jpg" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">Need For Speed</h5>
                        <p class="card-text">Corse ad alta velocità con auto personalizzabili e tracciati dinamici.</p>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2 fs-6">-30%</span>
                    </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card h-100 position-relative product-card">
                        <img src="./mediamanga/eldenring.webp" class="card-img-top" alt="Elden Ring">
                        <div class="card-body">
                            <h5 class="card-title">Elden Ring</h5>
                            <p class="card-text">Un GDR epico con battaglie strategiche e mondi incantati.</p>
                            <span class="badge bg-danger position-absolute top-0 end-0 m-2 fs-6">-30%</span>
                            <div class="my-3">
                                <span class="text-danger me-2" style="text-decoration:line-through;">9,90 €</span>
                                <span class="text-dark fw-bold">6,93 €</span>
                            </div>
                            <form method="POST" action="{{ route('cart.add', ['id' => 2]) }}">
                                @csrf
                                <button type="submit" class="btn btn-warning w-100 d-flex align-items-center justify-content-center gap-2" style="border-bottom:4px solid #ffe066;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="black" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M6 2l1.5 2M6 2l-1.5 2M6 2h12l1.5 2M19.5 4l-1.5 2M6 2v2m12-2v2M3 6h18l-1.5 14H4.5L3 6z"/>
                                    </svg>
                                    Aggiungi al Carrello
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
</header>
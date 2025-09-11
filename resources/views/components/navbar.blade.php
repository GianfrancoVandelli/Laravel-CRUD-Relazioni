
   <!--INIZIO NAVBAR -->
         <nav class="navbar navbar-expand-lg nav-custom fixed-top ">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">ManGames</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">        
                            <a class="nav-link " aria-current="page" href="{{ route('welcome') }}">Home</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('manga') }}">Manga</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('games') }}">Videogames</a>
                            </li>
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Registrati</a>
                            </li>
                            <a href="{{ route('cart') }}" class="nav-link text-white">
                            <span class="fs-4">🛒</span>
                            </a>
                        </ul>
                    </div>
                </div>
        </nav>

    <!-- FINE NAVBAR -->

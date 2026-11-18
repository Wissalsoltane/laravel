<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratoire Sécurité - Vulnérabilité XSS</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>


<body data-mode="{{ $mode }}">

    <nav class="navbar">
        <div class="navbar-title">🛡️ Laravel Security Lab</div>
        <div class="nav-links">
            <a href="/?mode=vuln" class="{{ $mode == 'vuln' ? 'active-vuln' : '' }}">🚨 Vulnérable</a>
            <a href="/?mode=secure" class="{{ $mode == 'secure' ? 'active-secure' : '' }}">✅ Sécurisé</a>
        </div>
    </nav>

    <div class="container">
        
        <div class="header-box">
            <h1>Moteur de recherche</h1>
            @if($mode == 'vuln')
                <span class="badge badge-vuln">🔴 Faille Ouverte</span>
            @else
                <span class="badge badge-secure">🟢 Protégé</span>
            @endif
        </div>

        <form id="searchForm" action="/" method="GET">
            <input type="hidden" name="mode" value="{{ $mode }}">
            <div class="search-bar">
                <input type="text" id="searchInput" name="q" placeholder="Entrez un mot ou un payload XSS..." required>
                <button type="submit">Chercher</button>
            </div>
        </form>

        <div class="attack-buttons">
            <span>Tests rapides :</span>
            <button type="button" class="btn-attack" onclick="testPopup()">💬 Pop-up (Alerte)</button>
            <button type="button" class="btn-attack" onclick="testDefacement()">☠️ Defacement (Hacked)</button>
            <button type="button" class="btn-attack" onclick="testRedirect()">🔄 Redirection</button>
        </div>

        @if(isset($query) && $query !== '')
            <div class="result-box {{ $mode == 'vuln' ? 'result-vuln' : 'result-secure' }}">
                <p class="result-title">Résultat de la recherche</p>
                <div class="result-content">
                    @if($mode == 'vuln')
                        {!! $query !!}
                    @else
                        {{ $query }}
                    @endif
                </div>
            </div>
        @endif

    </div>

    <!-- Importation ta3 JS -->
    <script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
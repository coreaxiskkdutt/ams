</main>
<footer class="border-top bg-white py-4 mt-auto">
    <div class="container text-center">
        <p class="small text-muted mb-0">
            Released under the <a href="https://www.gnu.org/licenses/gpl-3.0.html" target="_blank" rel="noopener" class="text-muted text-decoration-underline">GNU General Public License v3.0</a>.
            <br class="d-sm-none"> Designed and Developed by Coreaxis Software Systems
        </p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    var input = document.getElementById('quickSearchInput'), results = document.getElementById('quickSearchResults');
    if (!input || !results || typeof NAV_LINKS === 'undefined') return;
    var links = NAV_LINKS || [];
    input.addEventListener('input', function(){
        var q = this.value.trim().toLowerCase();
        if (!q) { results.style.display = 'none'; return; }
        var filtered = links.filter(function(l){ return l[0].toLowerCase().indexOf(q) !== -1 || l[1].toLowerCase().indexOf(q) !== -1; });
        if (!filtered.length) { results.innerHTML = '<div class="text-muted small text-center py-2">No results</div>'; }
        else {
            var html = '';
            for (var i = 0; i < filtered.length; i++) { html += '<a class="dropdown-item rounded py-2" href="' + BASE_URL + filtered[i][1] + '"><i class="bi bi-' + filtered[i][2] + ' me-2"></i>' + filtered[i][0] + '</a>'; }
            results.innerHTML = html;
        }
        results.style.display = 'block';
    });
    input.addEventListener('blur', function(){ setTimeout(function(){ results.style.display = 'none'; }, 200); });
    input.addEventListener('focus', function(){ if (this.value.trim()) results.style.display = 'block'; });
})();
</script>
</body>
</html>

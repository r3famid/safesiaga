import os

with open('index.php', 'r', encoding='utf-8') as f:
    html = f.read()

# Add error catcher
if 'id="errorOverlay"' not in html:
    error_catcher = """
<div id="errorOverlay" style="position:fixed; bottom:0; left:0; right:0; background:rgba(255,0,0,0.8); color:white; z-index:99999; max-height:50%; overflow:auto; padding:10px; font-family:monospace; display:none;"></div>
<script>
window.onerror = function(msg, url, line, col, error) {
    var overlay = document.getElementById('errorOverlay');
    overlay.style.display = 'block';
    overlay.innerHTML += '<p>ERROR: ' + msg + ' at line ' + line + ':' + col + '</p>';
    return false;
};
window.addEventListener("unhandledrejection", function(e) {
    var overlay = document.getElementById('errorOverlay');
    overlay.style.display = 'block';
    overlay.innerHTML += '<p>PROMISE REJECTION: ' + (e.reason && e.reason.message ? e.reason.message : e.reason) + '</p>';
});
function testLog(msg) {
    var overlay = document.getElementById('errorOverlay');
    overlay.style.display = 'block';
    overlay.innerHTML += '<p>LOG: ' + msg + '</p>';
}
</script>
"""
    # Insert right after <body>
    body_pos = html.find('<body')
    if body_pos != -1:
        body_end = html.find('>', body_pos)
        html = html[:body_end+1] + error_catcher + html[body_end+1:]
        with open('index.php', 'w', encoding='utf-8') as f:
            f.write(html)
        print("Error overlay injected.")
    else:
        print("Body tag not found.")
else:
    print("Error overlay already injected.")


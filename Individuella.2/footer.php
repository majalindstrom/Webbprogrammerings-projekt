<footer id="page-footer">
    <p>&copy; 2024 Maja Lindström. Individuellt projektarbete.</p>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var footer = document.getElementById('page-footer');
    var scrollHandler = function() {
        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
            footer.style.display = 'block'; 
        } else {
            footer.style.display = 'none';
        }
    };
    window.addEventListener('scroll', scrollHandler);
    window.addEventListener('resize', scrollHandler);
    scrollHandler(); 
});
</script>

</main>
    <footer class="py-4 text-center mt-5" style="background-color: var(--color-card);">
        <div class="container">
            <p class="text-secondary mb-0">
                &copy; <?= date('Y') ?> <?= esc($profil['nama_lengkap'] ?? 'Nama Anda') ?>. Dibuat dengan CodeIgniter 4.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

            navLinks.forEach(link => {
                if (link.getAttribute('href') === '<?= base_url('/') ?>' && currentPath === '/') {
                    link.classList.add('active');
                } 
                else if (link.getAttribute('href') !== '<?= base_url('/') ?>' && currentPath.startsWith(link.getAttribute('href'))) {
                    link.classList.add('active');
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const contactTrigger = document.getElementById('contact-trigger');
            const contactIcon = document.getElementById('contact-icon');
            const contactText = document.getElementById('contact-text');
            const socialLinks = document.getElementById('social-links');

            if (contactTrigger && socialLinks) {
                console.log('Animation elements found');
                
                contactTrigger.addEventListener('click', function(event) {
                    event.stopPropagation();
                    console.log('Button clicked');
                    
                    const isShowing = socialLinks.classList.contains('show');
                    
                    if (isShowing) {
                        socialLinks.classList.remove('show');
                        contactIcon.classList.remove('bi-x-lg');
                        contactIcon.classList.add('bi-envelope-fill');
                        contactText.innerText = 'Hubungi Saya';
                        contactTrigger.style.backgroundColor = '';
                        contactTrigger.style.borderColor = '';
                        console.log('Hiding social links');
                    } else {
                        socialLinks.classList.add('show');
                        contactIcon.classList.remove('bi-envelope-fill');
                        contactIcon.classList.add('bi-x-lg');
                        contactText.innerText = 'Tutup';
                        contactTrigger.style.backgroundColor = '#dc3545';
                        contactTrigger.style.borderColor = '#dc3545';
                        console.log('Showing social links');
                    }
                });

                document.addEventListener('click', function(event) {
                    const contactButtons = document.querySelector('.contact-buttons');
                    if (contactButtons && !contactButtons.contains(event.target) && socialLinks.classList.contains('show')) {
                        socialLinks.classList.remove('show');
                        contactIcon.classList.remove('bi-x-lg');
                        contactIcon.classList.add('bi-envelope-fill');
                        contactText.innerText = 'Hubungi Saya';
                        contactTrigger.style.backgroundColor = '';
                        contactTrigger.style.borderColor = '';
                        console.log('Closed by outside click');
                    }
                });

                socialLinks.addEventListener('click', function(event) {
                    event.stopPropagation();
                });

            } else {
                console.error('Required elements not found');
                console.log('contactTrigger:', contactTrigger);
                console.log('socialLinks:', socialLinks);
            }
        });
    </script>
</body>
</html>
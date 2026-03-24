            <?php if (isset($_SESSION['admin_id']) || isset($_SESSION['user_id'])): ?>
                </div> <!-- tutup main-content -->
            <?php endif; ?>
        </div> <!-- tutup row -->
    </div> <!-- tutup container-fluid -->

    <footer class="mt-5 py-4" style="background-color: var(--dark-color); color: var(--light-color);">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h4 class="mb-3" style="font-family: 'Cinzel', serif; color: var(--secondary-color);">Urban Library</h4>
                    <p>Perpustakaan lengkap dengan pengalaman membaca yang asik sambil membuka jendela dunia.</p>
                    <p class="mb-0"><i class="fas fa-map-marker-alt me-2"></i> Jl. in aja dulu No. 123, Bekaswis</p>
                    <p class="mb-0"><i class="fas fa-phone me-2"></i> 081525943239</p>
                    <p><i class="fas fa-envelope me-2"></i> UrbanLibrary@gmail.com</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5 class="mb-3">Jam Operasional</h5>
                    <p class="mb-1">Senin - Jumat: 08:00 - 20:00</p>
                    <p class="mb-1">Sabtu: 09:00 - 17:00</p>
                    <p class="mb-3">Minggu: 10:00 - 15:00</p>
                    
                    <div class="social-icons">
                        <a href="https://open.spotify.com/playlist/2wdewfrB7txNg7VVr9tb4B?si=49709671cd8b4076" class="text-light me-3"><i class="fab fa-spotify fa-lg"></i></a>
                        <a href="https://www.instagram.com/without.p.behind?igsh=OTN4YWRocXVmazM=" class="text-light me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="thub.com/wilsoon24" class="text-light"><i class="fab fa-github fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(212, 185, 150, 0.3);">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Urban Library. made by Gustav maulana</p>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Animasi untuk tombol dan elemen interaktif
        document.addEventListener('DOMContentLoaded', function() {
            // Efek hover untuk card
            const cards = document.querySelectorAll('.card-elegant');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Validasi form
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const requiredFields = this.querySelectorAll('[required]');
                    let valid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            field.classList.add('is-invalid');
                            valid = false;
                        } else {
                            field.classList.remove('is-invalid');
                        }
                    });
                    
                    if (!valid) {
                        e.preventDefault();
                        alert('Harap isi semua field yang wajib diisi!');
                    }
                });
            });
            
            // Auto-hide alert setelah 5 detik
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>
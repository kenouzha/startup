/* ============================================
   Syanatech Services - Script Principal (jQuery)
   Interactions, Animations, Inclusions
   ============================================ */

$(document).ready(function() {
    
    // ---------- Inclusion des composants ----------
    // Charger le header
    if ($('#header-placeholder').length) {
        $('#header-placeholder').load('_header.html');
    }
    
    // Charger la navigation
    if ($('#navigation-placeholder').length) {
        $('#navigation-placeholder').load('_navigation.html');
    }
    
    // Charger le footer
    if ($('#footer-placeholder').length) {
        $('#footer-placeholder').load('_footer.html');
    }
    
    // ---------- Animation au scroll ----------
    $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
            $('.navbar').addClass('shadow-lg');
        } else {
            $('.navbar').removeClass('shadow-lg');
        }
    });
    
    // ---------- Smooth scroll pour les ancres ----------
    $('a[href*="#"]:not([href="#"])').click(function() {
        if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && location.hostname === this.hostname) {
            var target = $(this.hash);
            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 70
                }, 1000);
                return false;
            }
        }
    });
    
    // ---------- Validation des formulaires ----------
    $('form').on('submit', function(e) {
        let isValid = true;
        $(this).find('input[required], textarea[required], select[required]').each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        // Validation email
        const email = $(this).find('input[type="email"]');
        if (email.length && email.val()) {
            const emailRegex = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            if (!emailRegex.test(email.val())) {
                email.addClass('is-invalid');
                isValid = false;
            }
        }
        
        // Validation mot de passe (au moins 6 caractères)
        const password = $(this).find('input[type="password"]');
        if (password.length && password.val() && password.val().length < 6) {
            password.addClass('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            showAlert('Veuillez remplir correctement tous les champs', 'danger');
        }
    });
    
    // ---------- Suppression des messages d'erreur à la saisie ----------
    $('input, textarea, select').on('input change', function() {
        $(this).removeClass('is-invalid');
    });
    
    // ---------- Alertes dynamiques ----------
    function showAlert(message, type) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        $('main').prepend(alertHtml);
        setTimeout(() => {
            $('.alert').fadeOut(500, function() {
                $(this).remove();
            });
        }, 5000);
    }
    
    // Exporter la fonction pour une utilisation globale
    window.showAlert = showAlert;
    
    // ---------- Animation des cartes ----------
    $('.card').hover(
        function() {
            $(this).css('transform', 'translateY(-5px)');
        },
        function() {
            $(this).css('transform', 'translateY(0)');
        }
    );
    
    // ---------- Compteur de caractères pour textarea ----------
    $('textarea[maxlength]').each(function() {
        const maxLength = $(this).attr('maxlength');
        const counter = $(`<small class="text-muted">${$(this).val().length}/${maxLength} caractères</small>`);
        $(this).after(counter);
        
        $(this).on('input', function() {
            counter.text(`${$(this).val().length}/${maxLength} caractères`);
        });
    });
    
    // ---------- Toggle password visibility ----------
    $('.toggle-password').click(function() {
        const input = $(this).prev('input');
        const type = input.attr('type') === 'password' ? 'text' : 'password';
        input.attr('type', type);
        $(this).toggleClass('fa-eye fa-eye-slash');
    });
    
    // ---------- Initialisation des tooltips Bootstrap ----------
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // ---------- Initialisation des popovers ----------
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // ---------- Confirmation de suppression ----------
    $('.btn-delete').click(function(e) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
            e.preventDefault();
        }
    });
    
    // ---------- Recherche instantanée ----------
    $('#search-input').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('.searchable-item').each(function() {
            const text = $(this).text().toLowerCase();
            if (text.indexOf(searchTerm) === -1) {
                $(this).hide();
            } else {
                $(this).show();
            }
        });
    });
    
    console.log('Syanatech Services - Interface chargée avec succès');
});
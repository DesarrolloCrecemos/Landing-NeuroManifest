/**
 * Prolend Landing Page JavaScript
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Toggle menú móvil
        $('.navbar-toggle').on('click', function() {
            $(this).toggleClass('active');
            $('.navbar-menu').toggleClass('active');
        });
        
        // Cerrar menú al hacer click en un link
        $('.navbar-link').on('click', function() {
            $('.navbar-menu').removeClass('active');
            $('.navbar-toggle').removeClass('active');
        });
        
        // Smooth scroll para los botones y navbar
        $('.prolend-btn[href^="#"], .navbar-link[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $(this.getAttribute('href'));
            
            if(target.length) {
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 80
                }, 800);
            }
        });

        // Animación de entrada para las tarjetas de productos
        if (typeof IntersectionObserver !== 'undefined') {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '0';
                        entry.target.style.transform = 'translateY(30px)';
                        
                        setTimeout(function() {
                            entry.target.style.transition = 'all 0.6s ease';
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, 100);
                        
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            // Observar las tarjetas de productos
            document.querySelectorAll('.prolend-product-card').forEach(function(card) {
                observer.observe(card);
            });

            // Observar los elementos de la sección de features
            document.querySelectorAll('.prolend-features-list li').forEach(function(item, index) {
                item.style.transitionDelay = (index * 0.1) + 's';
                observer.observe(item);
            });
        }

        // Efecto parallax suave en el hero
        $(window).on('scroll', function() {
            const scrolled = $(window).scrollTop();
            const heroImage = $('.prolend-hero-image');
            
            if (heroImage.length && scrolled < 600) {
                heroImage.css('transform', 'translateY(' + (scrolled * 0.3) + 'px)');
            }
        });

        // Agregar al carrito vía AJAX y redireccionar al carrito al terminar
        $('.prolend-product-btn').on('click', function(e) {
            e.preventDefault();

            const button = $(this);
            const productId = button.data('product-id');

            if (!productId) {
                console.error('No product ID found');
                return;
            }

            // Deshabilitar botón y cambiar texto
            button.prop('disabled', true);
            const originalText = button.text();
            button.text('AGREGANDO...');

            // Llamada AJAX a WooCommerce WC-AJAX add_to_cart endpoint
            $.post('?wc-ajax=add_to_cart', {
                product_id: productId,
                quantity: 1
            }).done(function(response) {
                // Redirigir al carrito (cart_url provisto por php)
                if (typeof neuromanifest_ajax !== 'undefined' && neuromanifest_ajax.cart_url) {
                    window.location.href = neuromanifest_ajax.cart_url;
                } else {
                    window.location.href = '/cart/';
                }
            }).fail(function() {
                // Fallback: intentar navegación directa al add-to-cart GET
                window.location.href = '/?add-to-cart=' + productId + '&quantity=1';
            }).always(function() {
                // restaurar estado si la navegación no ocurre de inmediato
                button.prop('disabled', false);
                button.text(originalText);
            });
        });

        // Actualizar cantidades en el carrito via AJAX
        $(document).on('change', '.qty-input', function() {
            var input = $(this);
            var qty = parseInt(input.val(), 10) || 1;
            var cartKey = input.data('cart-item-key');

            if (!cartKey) return;

            input.prop('disabled', true);

            $.post(neuromanifest_ajax.ajax_url, {
                action: 'neuromanifest_update_qty',
                cart_item_key: cartKey,
                quantity: qty,
                nonce: neuromanifest_ajax.nonce
            }, function(response) {
                input.prop('disabled', false);
                if (response && response.success) {
                    var d = response.data;
                    // Actualizar subtotal del ítem
                    input.closest('.cart-item').find('.subtotal-amount').html(d.item_subtotal_html);

                    // Actualizar totales del carrito (subtotal y total)
                    // Busca filas por label y reemplaza su valor
                    $('.cart-totals .cart-totals-row').each(function() {
                        var label = $(this).find('.row-label').text().trim().toLowerCase();
                        if (label.indexOf('subtotal') === 0) {
                            $(this).find('.row-value').html(d.cart_subtotal_html);
                        }
                        if (label.indexOf('total') === 0) {
                            $(this).find('.row-value').html(d.cart_total_html);
                        }
                    });

                } else {
                    var msg = (response && response.data) ? response.data : 'No se pudo actualizar el carrito';
                    alert(msg);
                }
            }, 'json').fail(function() {
                input.prop('disabled', false);
                alert('Error de red al actualizar la cantidad.');
            });

        });

        // Make product cards clickable (navigate to data-permalink) but ignore clicks on links/buttons inside
        document.querySelectorAll('.prolend-product-card[data-permalink]').forEach(function(card) {
            card.style.cursor = 'pointer';
            card.addEventListener('click', function(e) {
                // If the click originated inside an <a> or a button, don't navigate
                if (e.target.closest('a') || e.target.closest('button')) return;
                var url = card.getAttribute('data-permalink');
                if (url) window.location.href = url;
            });
        });

        // Equalize product info heights so cards match without truncating text
        function equalizeProductInfo() {
            try {
                var grids = document.querySelectorAll('.prolend-products-grid');
                grids.forEach(function(grid) {
                    var infos = Array.prototype.slice.call(grid.querySelectorAll('.prolend-product-info'));
                    if (!infos.length) return;
                    // reset
                    infos.forEach(function(i) { i.style.height = 'auto'; });
                    // compute max
                    var max = infos.reduce(function(acc, el) { return Math.max(acc, el.offsetHeight); }, 0);
                    // apply
                    infos.forEach(function(i) { i.style.height = max + 'px'; });
                });
            } catch (e) {
                console.warn('equalizeProductInfo error', e);
            }
        }

        // debounce helper
        function debounce(fn, wait) {
            var t;
            return function() { clearTimeout(t); t = setTimeout(fn, wait); };
        }

        // Run after images load and on resize
        window.addEventListener('load', function() {
            // small timeout to let layout settle
            setTimeout(equalizeProductInfo, 120);
        });

        // also run when individual product images finish loading (in case of late-loaded thumbnails)
        document.querySelectorAll('.prolend-product-image img').forEach(function(img) {
            if (img.complete) return;
            img.addEventListener('load', debounce(equalizeProductInfo, 80));
        });

        window.addEventListener('resize', debounce(equalizeProductInfo, 120));

        // initial attempt (in case images already loaded)
        setTimeout(equalizeProductInfo, 200);

        // Diagnóstico: resaltar y loggear links `tel:` sin modificarlos
        (function diagnoseTelLinks() {
            try {
                var telLinks = document.querySelectorAll('a[href^="tel:"]');
                if (telLinks && telLinks.length) {
                    console.warn('neuromanifest: detected tel: links on page:', telLinks.length);
                    telLinks.forEach(function(a, i) {
                        console.groupCollapsed('tel link #' + (i+1));
                        console.log(a.outerHTML);
                        console.groupEnd();
                        // Add a visual outline so it's obvious on the page
                        a.style.outline = '3px dashed rgba(255,0,0,0.9)';
                        a.style.outlineOffset = '4px';
                        a.setAttribute('data-neuromanifest-tel-detected', '1');
                    });
                } else {
                    console.info('neuromanifest: no tel: links detected');
                }
            } catch (e) {
                console.error('neuromanifest: diagnostic error', e);
            }
        })();
    });

})(jQuery);

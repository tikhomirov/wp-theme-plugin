<?php

namespace theme_plugin\components;

class ToTop
{
    public function add_actions()
    {
        add_action('wp_enqueue_scripts', [$this, 'scripts'], 9);
        add_action('wp_footer', [$this, 'render_html']);
    }

    public function scripts()
    {
        wp_add_inline_style('wp-theme', $this->css());
        wp_add_inline_script('jquery', $this->js());
    }

    public function render_html()
    {
        ?>
		<button type="button" class="back-to-top" aria-label="<?php echo esc_attr__('Наверх', 'wp-theme'); ?>" disabled>
			<i class="icon-arrow-up" aria-hidden="true"></i>
		</button>
		<?php
    }

    public function css()
    {
        ob_start()
        ?>
			<style>
                .back-to-top {
                    position: fixed;
                    bottom: 30px;
                    right: 15px;
                    opacity: 0;
                    visibility: hidden;
                    padding: 0;
                    appearance: none;
                    touch-action: manipulation;
                    transition: opacity .3s ease, background-color .3s ease, color .3s ease;
                    cursor: pointer;
                    width: 50px;
                    height: 50px;
                    text-align: center;
                    overflow: hidden;
                    z-index: 5000;
                    color: #32323f;
                    border: 2px solid #cecece;
                    border-radius: 100px;
                }
                .back-to-top {
                    box-shadow: 0 3px 13px 1px rgba(0,0,0,.12);
                    background-color: #fff;
                    border-width: 0!important;
                    font-size: 20px;
                }
                .back-to-top:hover {
                    background: #32323f;
                    color: #cecece;
                }
                .back-to-top:focus-visible {
                    outline: 2px solid #32323f;
                    outline-offset: 3px;
                }
                .back-to-top.active {
                    opacity: 1;
                    visibility: visible;
                }
                @media (prefers-reduced-motion: reduce) {
                    .back-to-top {
                        transition: none;
                    }
                }
                .back-to-top i {
                    display: block;
                    line-height: 46px;
                    font-size: 20px;
                }
			</style>
			<?php
        return str_replace(['<style>', '</style>'], [''], ob_get_clean());
    }

    public function js()
    {
        ob_start();
        ?>
		<script>
            jQuery(function ($) {
                const button = $('.back-to-top');
                button.on('click', function () {
                    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    window.scrollTo({top: 0, behavior: reducedMotion ? 'instant' : 'smooth'});
                });

                function updateButton() {
                    const visible = $(window).scrollTop() > 350;
                    button.toggleClass('active', visible).prop('disabled', !visible);
                }

                $(window).on('scroll', updateButton);
                updateButton();
            });
		</script>
		<?php
        return str_replace(['<script>', '</script>'], [''], ob_get_clean());
    }
}

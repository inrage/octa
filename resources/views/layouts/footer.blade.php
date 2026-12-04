<footer class="mt-12">
    @if (has_nav_menu('footer_navigation'))
        <nav class="nav-footer" aria-label="{{ wp_get_nav_menu_name('footer_navigation') }}">
            {!! wp_nav_menu(['theme_location' => 'footer_navigation', 'menu_class' => 'nav', 'container' => false, 'echo' => false]) !!}
        </nav>
    @endif
</footer>

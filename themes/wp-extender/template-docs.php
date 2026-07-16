<?php
/**
 * Template Name: Docs Template
 */
get_header();

$sidebar_map   = docsclone_get_sidebar_map();
$all_slugs     = docsclone_get_all_slugs();
$path          = trim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' );
$current_title = isset( $all_slugs[$path] ) ? $all_slugs[$path] : 'Documentation';
?>

<style>
/* ── Layout ── */
.docs-layout {
    display: flex;
    min-height: 80vh;
    background: #0d1117;
}

/* ── Sidebar ── */
.docs-sidebar {
    width: 300px;
    min-width: 300px;
    background: #111827;
    padding: 28px 0;
    border-right: 1px solid #1f2937;
    overflow-y: auto;
    position: sticky;
    top: 0;
    max-height: 100vh;
}

.sidebar-section { margin-bottom: 8px; }

.sidebar-section-heading {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #4b5563;
    padding: 16px 20px 6px;
    display: block;
}

/* Flat links (top-level inside a section) */
.sidebar-link {
    display: block;
    padding: 7px 20px;
    color: #9ca3af;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.15s;
    border-left: 3px solid transparent;
}
.sidebar-link:hover { color: #fff; background: #1f2937; }
.sidebar-link.active {
    color: #a78bfa;
    background: #1f2937;
    border-left-color: #7c3aed;
    font-weight: 600;
}

/* ── Collapsible sub-groups ── */
.sidebar-group { }

.sidebar-group-toggle {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 7px 20px;
    color: #6b7280;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    user-select: none;
    transition: color 0.15s;
}
.sidebar-group-toggle:hover { color: #d1d5db; }

.sidebar-group-toggle .arrow {
    font-size: 10px;
    transition: transform 0.2s;
    display: inline-block;
}
.sidebar-group.open .sidebar-group-toggle .arrow {
    transform: rotate(90deg);
}

.sidebar-group-links {
    display: none;
    padding-left: 12px;
}
.sidebar-group.open .sidebar-group-links {
    display: block;
}

.sidebar-group-links .sidebar-link {
    font-size: 13px;
    padding: 6px 20px;
    color: #6b7280;
}
.sidebar-group-links .sidebar-link:hover { color: #d1d5db; }
.sidebar-group-links .sidebar-link.active {
    color: #a78bfa;
    border-left-color: #7c3aed;
    background: #1a1f2e;
}

/* ── Content area ── */
.docs-content {
    flex: 1;
    padding: 48px 64px;
    color: #e5e7eb;
    max-width: 860px;
}

.docs-content h1 {
    font-size: 32px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 8px;
    line-height: 1.2;
}
.docs-content h2 {
    font-size: 22px;
    font-weight: 700;
    color: #fff;
    margin: 40px 0 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid #1f2937;
}
.docs-content h3 {
    font-size: 17px;
    font-weight: 600;
    color: #e5e7eb;
    margin: 28px 0 10px;
}
.docs-content p {
    color: #9ca3af;
    line-height: 1.8;
    margin-bottom: 16px;
    font-size: 15px;
}
.docs-content ul, .docs-content ol {
    color: #9ca3af;
    padding-left: 24px;
    margin-bottom: 16px;
    line-height: 1.8;
    font-size: 15px;
}
.docs-content a { color: #7c3aed; text-decoration: underline; }
.docs-content a:hover { color: #a78bfa; }
.docs-content code {
    background: #1f2937;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 13px;
    color: #a78bfa;
    font-family: monospace;
}
.docs-content pre {
    background: #1f2937;
    padding: 20px;
    border-radius: 8px;
    overflow-x: auto;
    margin-bottom: 20px;
    font-size: 13px;
}
.docs-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    border: 1px solid #1f2937;
    margin: 16px 0;
    display: block;
}
.docs-content table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    font-size: 14px;
}
.docs-content table th {
    background: #1f2937;
    color: #fff;
    padding: 10px 14px;
    text-align: left;
    font-weight: 600;
}
.docs-content table td {
    padding: 10px 14px;
    border-bottom: 1px solid #1f2937;
    color: #9ca3af;
}

/* ── Responsive ── */
@media (max-width: 768px) {
    .docs-layout { flex-direction: column; }
    .docs-sidebar { width: 100%; min-width: unset; position: relative; max-height: none; }
    .docs-content { padding: 28px 20px; }
}
</style>

<div class="docs-layout">

    <!-- SIDEBAR -->
    <aside class="docs-sidebar">
        <?php foreach ( $sidebar_map as $section_title => $items ) : ?>
            <div class="sidebar-section">
                <span class="sidebar-section-heading"><?php echo esc_html( $section_title ); ?></span>

                <?php foreach ( $items as $key => $value ) : ?>

                    <?php if ( $key === '_flat' && is_array( $value ) ) : ?>
                        <?php foreach ( $value as $slug => $title ) : ?>
                            <a href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>"
                               class="sidebar-link <?php echo ( $path === $slug ) ? 'active' : ''; ?>">
                                <?php echo esc_html( $title ); ?>
                            </a>
                        <?php endforeach; ?>

                    <?php elseif ( is_array( $value ) ) : ?>
                        <?php
                        // Check if any child is active so we auto-open this group
                        $group_has_active = false;
                        foreach ( $value as $slug => $title ) {
                            if ( $path === $slug ) { $group_has_active = true; break; }
                        }
                        ?>
                        <div class="sidebar-group <?php echo $group_has_active ? 'open' : ''; ?>">
                            <div class="sidebar-group-toggle">
                                <span><?php echo esc_html( $key ); ?></span>
                                <span class="arrow">▶</span>
                            </div>
                            <div class="sidebar-group-links">
                                <?php foreach ( $value as $slug => $title ) : ?>
                                    <a href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>"
                                       class="sidebar-link <?php echo ( $path === $slug ) ? 'active' : ''; ?>">
                                        <?php echo esc_html( $title ); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    <?php else : ?>
                        <a href="<?php echo esc_url( home_url( '/' . $key . '/' ) ); ?>"
                           class="sidebar-link <?php echo ( $path === $key ) ? 'active' : ''; ?>">
                            <?php echo esc_html( $value ); ?>
                        </a>
                    <?php endif; ?>

                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </aside>

    <!-- CONTENT -->
    <main class="docs-content">
        <?php
        $content_file = get_template_directory() . '/content/' . $path . '.php';
        if ( file_exists( $content_file ) ) {
            include $content_file;
        } else {
            echo '<h1>' . esc_html( $current_title ) . '</h1>';
            echo '<p>Content coming soon.</p>';
        }
        ?>
    </main>

</div>

<!-- Collapsible sidebar JS -->
<script>
document.querySelectorAll('.sidebar-group-toggle').forEach(function(toggle) {
    toggle.addEventListener('click', function() {
        var group = this.closest('.sidebar-group');
        group.classList.toggle('open');
    });
});
</script>

<?php get_footer(); ?>
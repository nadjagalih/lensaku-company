<?php
$companyName = $companyName ?? "LENSAKU CREATIVE";
$priceListUrl = $priceListUrl ?? "http://linktr.ee/lensakupricelist";
$requestPath = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?? '');
$scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
$isPortfolioPage = preg_match('#/portfolio/?$#', $requestPath) === 1 || str_ends_with($scriptName, '/view/portofolio/portfolio.php');
$homePrefix = $isPortfolioPage ? './index.php' : '';
?>
<header class="ls-site-header">
    <nav class="ls-site-nav" aria-label="Navigasi utama">
        <a class="ls-nav-logo" href="<?php echo $homePrefix; ?>#hero"><?php echo strtok($companyName, ' '); ?><span>KU</span> <?php echo explode(' ', $companyName)[1]; ?></a>
        <ul class="ls-nav-links">
            <li><a href="<?php echo $homePrefix; ?>#why">About</a></li>
            <li><a href="<?php echo $homePrefix; ?>#process">Services</a></li>
            <li><a href="<?php echo $homePrefix; ?>#services">Work</a></li>
            <li><a href="<?php echo $homePrefix; ?>#testimonials">Feedback</a></li>
            <li><a href="<?php echo $homePrefix; ?>#faq">FAQ</a></li>
            <li><a href="<?php echo $homePrefix; ?>#cta">Contact</a></li>
            <li><a href="<?php echo $priceListUrl; ?>" target="_blank" rel="noopener" class="ls-nav-cta">Hubungi Admin</a></li>
        </ul>
    </nav>
</header>

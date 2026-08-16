<?php
$activeMenu = 'dashboard';
$pageTitle = 'Dashboard';
$pageHeading = 'Dashboard';

require_once dirname(__DIR__) . '/includes/data.php';

$serviceCount = count(get_services(false));
$projectCount = count(get_projects(false));
$counterCount = count(get_counters(false));
$messageCount = (int) db()->query("SELECT COUNT(*) FROM ContactMessages WHERE Status = 'Yeni'")->fetchColumn();

require __DIR__ . '/includes/header.php';

$stats = [
    ['label' => 'Hizmetler', 'value' => (string) $serviceCount, 'meta' => 'Kayıt', 'metaClass' => '', 'href' => 'services.php'],
    ['label' => 'Projeler', 'value' => (string) $projectCount, 'meta' => 'Galeri öğesi', 'metaClass' => '', 'href' => 'projects.php'],
    ['label' => 'Sayaç', 'value' => (string) $counterCount, 'meta' => 'Gösterge', 'metaClass' => '', 'href' => 'counter.php'],
    ['label' => 'Mesaj', 'value' => (string) $messageCount, 'meta' => 'Yanıt bekliyor', 'metaClass' => $messageCount > 0 ? 'warn' : '', 'href' => 'messages.php'],
];

$quickPages = [
    ['title' => 'Hizmetlerimiz', 'path' => 'services.php', 'desc' => 'Ana sayfa hizmet kartlarını yönet'],
    ['title' => 'Sayaç', 'path' => 'counter.php', 'desc' => 'Sayısal göstergeleri düzenle'],
    ['title' => 'Projelerimiz', 'path' => 'projects.php', 'desc' => 'Proje galerisini yönet'],
    ['title' => 'Biz Kimiz', 'path' => 'about.php', 'desc' => 'Hakkımızda metinlerini güncelle'],
    ['title' => 'Mesajlar', 'path' => 'messages.php', 'desc' => 'İletişim formundan gelen mesajlar'],
    ['title' => 'İletişim', 'path' => 'contact.php', 'desc' => 'İletişim bilgilerini düzenle'],
];
?>

            <section class="stats">
                <?php foreach ($stats as $stat): ?>
                    <article class="stat-card" style="cursor:pointer;" onclick="location.href='<?php echo htmlspecialchars($stat['href']); ?>'">
                        <div class="stat-label"><?php echo htmlspecialchars($stat['label']); ?></div>
                        <div class="stat-value"><?php echo htmlspecialchars($stat['value']); ?></div>
                        <div class="stat-meta <?php echo htmlspecialchars($stat['metaClass']); ?>">
                            <?php echo htmlspecialchars($stat['meta']); ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>

            <section class="grid-2">
                <div class="panel">
                    <div class="panel-head">
                        <h2>Yönetim Modülleri</h2>
                        <a class="btn btn-accent btn-sm" href="../index.php" target="_blank">Siteyi Görüntüle</a>
                    </div>
                    <ul class="quick-list">
                        <?php foreach ($quickPages as $page): ?>
                            <li>
                                <a href="<?php echo htmlspecialchars($page['path']); ?>">
                                    <div>
                                        <strong><?php echo htmlspecialchars($page['title']); ?></strong>
                                        <span><?php echo htmlspecialchars($page['desc']); ?></span>
                                    </div>
                                    <span class="arrow">→</span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="panel">
                    <div class="panel-head">
                        <h2>Hızlı Bilgi</h2>
                    </div>
                    <div class="panel-body">
                        <p class="page-note">
                            Sol menüden ana sayfa bölümlerini yönetebilirsiniz.
                            Her sayfa ilgili içerik alanına karşılık gelir.
                        </p>
                        <table>
                            <thead>
                                <tr>
                                    <th>Bölüm</th>
                                    <th>Durum</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Hizmetlerimiz</td>
                                    <td><span class="badge badge-ok">Hazır</span></td>
                                </tr>
                                <tr>
                                    <td>Sayaç</td>
                                    <td><span class="badge badge-ok">Hazır</span></td>
                                </tr>
                                <tr>
                                    <td>Projelerimiz</td>
                                    <td><span class="badge badge-ok">Hazır</span></td>
                                </tr>
                                <tr>
                                    <td>Biz Kimiz</td>
                                    <td><span class="badge badge-ok">Hazır</span></td>
                                </tr>
                                <tr>
                                    <td>İletişim</td>
                                    <td><span class="badge badge-ok">Hazır</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

<?php require __DIR__ . '/includes/footer.php'; ?>

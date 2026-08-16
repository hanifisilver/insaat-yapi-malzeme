<?php
/**
 * Proje galerisi sekmeleri + içerik.
 * Beklenen değişkenler (yoksa DB'den yüklenir): $projectCategories, $siteProjects
 */
if (!isset($projectCategories)) {
    $projectCategories = get_project_categories(true);
}
if (!isset($siteProjects)) {
    $siteProjects = get_projects(true, null, null, true);
}

$render_project_card = static function (array $project): void {
    $link = 'project_details.php?id=' . (int) row_get($project, 'ProjectsID');
    $storedLink = trim((string) row_get($project, 'DetailLink', ''));
    if ($storedLink !== '' && strpos($storedLink, 'project_details.php') === false) {
        $link = $storedLink;
    }
    $title = row_get($project, 'Title', '');
    $subtitle = row_get($project, 'Subtitle', '') ?: row_get($project, 'CategoryName', '');
    $image = row_get($project, 'ImagePath', 'assets/img/gallery/project1.png');
    ?>
    <div class="col-lg-4 col-md-6">
        <div class="single-project mb-30">
            <div class="project-img">
                <img src="<?php echo e($image); ?>" alt="<?php echo e($title); ?>">
            </div>
            <div class="project-cap">
                <a href="<?php echo e($link); ?>" class="plus-btn"><i class="ti-plus"></i></a>
                <h4><a href="<?php echo e($link); ?>"><?php echo e($title); ?></a></h4>
                <h4><a href="<?php echo e($link); ?>"><?php echo e($subtitle); ?></a></h4>
            </div>
        </div>
    </div>
    <?php
};
?>
 
</div>
</div>
</div>
<div class="row">
    <div class="col-12">
        <div class="tab-content active" id="nav-tabContent">
            <div class="tab-pane fade active show" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="project-caption">
                    <div class="row">
                        <?php foreach ($siteProjects as $project) {
                            $render_project_card($project);
                        } ?>
                    </div>
                </div>
            </div>
            <?php foreach ($projectCategories as $cat): ?>
                <?php
                $slug = preg_replace('/[^a-z0-9\-]/', '', (string) row_get($cat, 'Slug', 'cat-' . row_get($cat, 'ProjectCategoriesID')));
                $catId = (int) row_get($cat, 'ProjectCategoriesID');
                ?>
                <div class="tab-pane fade" id="nav-<?php echo e($slug); ?>" role="tabpanel"
                    aria-labelledby="nav-<?php echo e($slug); ?>-tab">
                    <div class="project-caption">
                        <div class="row">
                            <?php foreach ($siteProjects as $project): ?>
                                <?php if ((int) row_get($project, 'ProjectCategoriesID') === $catId) {
                                    $render_project_card($project);
                                } ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Base Layout untuk SPA Pages -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Dynamic Title -->
    <title><?= $this->renderSection('title', true) ?> - AmandaForm</title>
    
    <!-- Meta Tags -->
    <meta name="description" content="<?= $this->renderSection('meta_description', true) ?: 'AmandaForm - Platform Manajemen Form Digital' ?>">
    <meta name="keywords" content="<?= $this->renderSection('meta_keywords', true) ?: 'form, survey, questionnaire' ?>">
    
    <!-- Page Specific Meta -->
    <?= $this->renderSection('meta') ?>
    
    <!-- Styles -->
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <!-- Main Content -->
    <div class="page-wrapper">
        <?= $this->renderSection('content') ?>
    </div>
    
    <!-- Page Specific Scripts -->
    <?= $this->renderSection('scripts') ?>
</body>
</html>

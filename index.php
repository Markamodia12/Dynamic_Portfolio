<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/db.php';

require_login();
$pdo = get_db();
$user = current_user();
$userId = $user['id'];

// Fetch data
$aboutStmt = $pdo->prepare('SELECT * FROM about WHERE user_id = :uid LIMIT 1');
$aboutStmt->execute(['uid' => $userId]);
$about = $aboutStmt->fetch() ?: [];

$skillsStmt = $pdo->prepare('SELECT * FROM skills WHERE user_id = :uid ORDER BY created_at DESC');
$skillsStmt->execute(['uid' => $userId]);
$skills = $skillsStmt->fetchAll();

$projectsStmt = $pdo->prepare('SELECT * FROM projects WHERE user_id = :uid ORDER BY created_at DESC');
$projectsStmt->execute(['uid' => $userId]);
$projects = $projectsStmt->fetchAll();

$educationStmt = $pdo->prepare('SELECT * FROM education WHERE user_id = :uid ORDER BY created_at DESC');
$educationStmt->execute(['uid' => $userId]);
$education = $educationStmt->fetchAll();

$fullName = $user['full_name'] ?? 'User';
$initials = user_initials($fullName);
$title = $about['title'] ?? 'Your Title';
$headline = $about['headline'] ?? 'Craft your standout headline here.';
$bio = $about['bio'] ?? 'Add your professional bio in the About section below.';
$heroImage = $about['hero_image_url'] ?? 'images/me.jpg';
$aboutImage = $about['photo_url'] ?? 'images/me.jpg';
$cvUrl = $about['cv_url'] ?? '#';
$contactEmail = $about['contact_email'] ?? '';
$contactPhone = $about['contact_phone'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo sanitize($fullName); ?> | Resume CMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="blur"></div>
  <div class="page">
    <header>
      <nav>
        <div class="brand">
          <span class="avatar"><?php echo sanitize($initials); ?></span>
          <?php echo sanitize($fullName); ?>
        </div>
        <div class="menu">
          <a href="#home">Home</a>
          <a href="#about">About Me</a>
          <a href="#projects">Projects</a>
          <a href="#education">Education</a>
        </div>
        <div class="nav-actions">
          <a class="btn btn-primary" href="logout.php">Logout</a>
        </div>
      </nav>
    </header>

    <section class="hero" id="home">
      <div class="halo" aria-hidden="true"></div>
      <div class="hero-left">
        <div class="eyebrow"><span></span>Hi I am</div>
        <h1 class="name"><?php echo sanitize($fullName); ?></h1>
        <div class="title"><?php echo sanitize($title); ?></div>
        <p class="copy"><?php echo sanitize($headline); ?></p>
        <div class="actions">
          <a class="btn btn-primary" href="#contact">Hire Me</a>
          <a class="btn btn-ghost" href="<?php echo sanitize($cvUrl); ?>" download>Download CV</a>
        </div>
        <div class="stats">
          <div class="stat-card">
            <p class="stat-value"><?php echo count($projects); ?></p>
            <p class="stat-label">Projects</p>
          </div>
          <div class="stat-card">
            <p class="stat-value"><?php echo count($skills); ?></p>
            <p class="stat-label">Skills</p>
          </div>
          <div class="stat-card">
            <p class="stat-value"><?php echo count($education); ?></p>
            <p class="stat-label">Education/Certs</p>
          </div>
        </div>
      </div>
      <div class="hero-right">
        <div class="photo-wrap">
          <img src="<?php echo sanitize($heroImage); ?>" alt="Portrait">
        </div>
      </div>
    </section>

    <section class="about" id="about">
      <div class="about-grid">
        <div class="arch-frame">
          <img src="<?php echo sanitize($aboutImage); ?>" alt="Portrait">
        </div>
        <div>
          <h2>About Me</h2>
          <p><?php echo nl2br(sanitize($bio)); ?></p>
          <?php if ($cvUrl && $cvUrl !== '#'): ?>
            <a class="btn btn-primary" href="<?php echo sanitize($cvUrl); ?>" download>Download CV</a>
          <?php endif; ?>
          <div class="skill-row">
            <?php foreach ($skills as $skill): ?>
              <div class="skill">
                <div class="ring" style="--value: <?php echo ((int)$skill['proficiency'])/100; ?>;">
                  <span><?php echo (int)$skill['proficiency']; ?>%</span>
                </div>
                <label><?php echo sanitize($skill['name']); ?></label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <section class="projects" id="projects">
      <div class="projects-header">
        <h2>Projects</h2>
      </div>
      <div class="proj-grid">
        <?php foreach ($projects as $project): ?>
          <article class="project-card">
            <div class="project-thumb">
              <img src="<?php echo sanitize($project['image_url'] ?: 'images/me.jpg'); ?>" alt="Project image">
            </div>
            <div class="project-body">
              <h3><?php echo sanitize($project['title']); ?></h3>
              <?php if ($project['tech_stack']): ?>
                <p class="project-tag"><?php echo sanitize($project['tech_stack']); ?></p>
              <?php endif; ?>
              <p><?php echo sanitize($project['description']); ?></p>
              <?php if ($project['link']): ?>
                <a class="btn btn-ghost" href="<?php echo sanitize($project['link']); ?>" target="_blank" rel="noreferrer">View</a>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="edu" id="education">
      <h2>Education &amp; Certifications</h2>
      <div class="timeline">
        <?php foreach ($education as $edu): ?>
          <div class="timeline-item">
            <div class="timeline-meta">
              <span class="pill"><?php echo sanitize($edu['year'] ?: ''); ?></span>
            </div>
            <div class="timeline-body">
              <h4><?php echo sanitize($edu['school']); ?></h4>
              <p class="muted"><?php echo sanitize($edu['degree']); ?></p>
              <?php if ($edu['certification_name']): ?>
                <p class="muted">Certification: <?php echo sanitize($edu['certification_name']); ?><?php if ($edu['issuer']) echo ' · ' . sanitize($edu['issuer']); ?></p>
              <?php endif; ?>
              <p><?php echo sanitize($edu['summary']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="contact" id="contact">
      <div class="contact-header">
        <h2>Contact me</h2>
        <p>Reach out using the details below.</p>
      </div>
      <div class="contact-card">
        <div class="contact-details">
          <?php if ($contactEmail): ?><p><i class="fa fa-envelope"></i> <?php echo sanitize($contactEmail); ?></p><?php endif; ?>
          <?php if ($contactPhone): ?><p><i class="fa fa-phone"></i> <?php echo sanitize($contactPhone); ?></p><?php endif; ?>
        </div>
      </div>
    </section>

    <footer class="footer">
      <div class="footer-inner">
        <div class="footer-brand">
          <span class="avatar sm"><?php echo sanitize($initials); ?></span>
          <?php echo sanitize($fullName); ?>
        </div>
        <div class="footer-nav">
          <a href="#home">Home</a>
          <a href="#about">About me</a>
          <a href="#projects">Portfolio</a>
          <a href="#contact">Contact me</a>
        </div>
        <div class="footer-meta">
          <span><?php echo sanitize($contactEmail); ?></span>
          <span><?php echo sanitize($contactPhone); ?></span>
          <span>Resume CMS</span>
        </div>
      </div>
    </footer>
  </div>

  <!-- Admin panel -->
  <aside class="admin-panel" id="admin-panel">
    <div class="admin-header">
      <div>
        <p class="eyebrow"><span></span>Content Manager</p>
        <h3>Resume CMS</h3>
      </div>
      <div class="admin-actions">
        <span class="status">Logged in as <?php echo sanitize($fullName); ?></span>
        <a class="btn btn-ghost" href="logout.php">Logout</a>
      </div>
    </div>

    <section class="admin-section">
      <h4>Profile basics</h4>
      <form id="about-form" class="admin-grid">
        <label>Title
          <input type="text" name="title" value="<?php echo sanitize($about['title'] ?? ''); ?>">
        </label>
        <label>Hero headline
          <textarea name="headline" rows="2"><?php echo sanitize($about['headline'] ?? ''); ?></textarea>
        </label>
        <label>About / bio
          <textarea name="bio" rows="3"><?php echo sanitize($about['bio'] ?? ''); ?></textarea>
        </label>
        <label>Hero image URL
          <input type="url" name="hero_image_url" value="<?php echo sanitize($about['hero_image_url'] ?? ''); ?>">
        </label>
        <label>About image URL
          <input type="url" name="photo_url" value="<?php echo sanitize($about['photo_url'] ?? ''); ?>">
        </label>
        <label>CV download URL
          <input type="url" name="cv_url" value="<?php echo sanitize($about['cv_url'] ?? ''); ?>">
        </label>
        <label>Contact email
          <input type="email" name="contact_email" value="<?php echo sanitize($about['contact_email'] ?? ''); ?>">
        </label>
        <label>Contact phone
          <input type="text" name="contact_phone" value="<?php echo sanitize($about['contact_phone'] ?? ''); ?>">
        </label>
        <div class="full-row">
          <button type="submit" class="btn btn-primary full">Save profile</button>
        </div>
      </form>
    </section>

    <section class="admin-section">
      <div class="section-head">
        <h4>Skills</h4>
        <small>Add, edit, delete skills.</small>
      </div>
      <form id="skill-form" class="inline-form">
        <input type="hidden" name="id" value="">
        <input type="text" name="name" placeholder="Skill name" required>
        <input type="number" name="proficiency" placeholder="Percent" min="0" max="100" required>
        <input type="text" name="icon" placeholder="Icon (optional)">
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-ghost" id="reset-skill">Reset</button>
      </form>
      <div id="skill-list" class="admin-list">
        <?php foreach ($skills as $skill): ?>
          <div class="admin-item" data-id="<?php echo $skill['id']; ?>" data-section="skills">
            <div>
              <strong><?php echo sanitize($skill['name']); ?></strong>
              <span class="muted"><?php echo (int)$skill['proficiency']; ?>%</span>
            </div>
            <div class="actions">
              <button class="btn btn-ghost edit-btn" data-id="<?php echo $skill['id']; ?>" data-name="<?php echo sanitize($skill['name']); ?>" data-proficiency="<?php echo (int)$skill['proficiency']; ?>" data-icon="<?php echo sanitize($skill['icon']); ?>">Edit</button>
              <button class="btn btn-ghost danger delete-btn" data-id="<?php echo $skill['id']; ?>" data-endpoint="api/skills.php">Delete</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="admin-section">
      <div class="section-head">
        <h4>Projects</h4>
        <small>Manage portfolio projects.</small>
      </div>
      <form id="project-form" class="admin-grid">
        <input type="hidden" name="id" value="">
        <label>Project title
          <input type="text" name="title" required>
        </label>
        <label>Description
          <textarea name="description" rows="2"></textarea>
        </label>
        <label>Tech stack
          <input type="text" name="tech_stack">
        </label>
        <label>Project link
          <input type="url" name="link">
        </label>
        <label>Image/GIF URL
          <input type="url" name="image_url">
        </label>
        <div class="full-row">
          <button type="submit" class="btn btn-primary full">Save project</button>
        </div>
      </form>
      <div id="project-list" class="admin-list">
        <?php foreach ($projects as $project): ?>
          <div class="admin-item" data-id="<?php echo $project['id']; ?>" data-section="projects">
            <div>
              <strong><?php echo sanitize($project['title']); ?></strong>
              <span class="muted"><?php echo sanitize($project['tech_stack']); ?></span>
            </div>
            <div class="actions">
              <button class="btn btn-ghost edit-btn"
                data-id="<?php echo $project['id']; ?>"
                data-title="<?php echo sanitize($project['title']); ?>"
                data-description="<?php echo sanitize($project['description']); ?>"
                data-tech_stack="<?php echo sanitize($project['tech_stack']); ?>"
                data-link="<?php echo sanitize($project['link']); ?>"
                data-image_url="<?php echo sanitize($project['image_url']); ?>">Edit</button>
              <button class="btn btn-ghost danger delete-btn" data-id="<?php echo $project['id']; ?>" data-endpoint="api/projects.php">Delete</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="admin-section">
      <div class="section-head">
        <h4>Education / Certifications</h4>
        <small>Add milestones, edit, or delete.</small>
      </div>
      <form id="edu-form" class="admin-grid">
        <input type="hidden" name="id" value="">
        <label>School / Program
          <input type="text" name="school" required>
        </label>
        <label>Degree
          <input type="text" name="degree">
        </label>
        <label>Year
          <input type="text" name="year">
        </label>
        <label>Certification name
          <input type="text" name="certification_name">
        </label>
        <label>Issuer
          <input type="text" name="issuer">
        </label>
        <label>Summary
          <textarea name="summary" rows="2"></textarea>
        </label>
        <div class="full-row">
          <button type="submit" class="btn btn-primary full">Save entry</button>
        </div>
      </form>
      <div id="edu-list" class="admin-list">
        <?php foreach ($education as $edu): ?>
          <div class="admin-item" data-id="<?php echo $edu['id']; ?>" data-section="education">
            <div>
              <strong><?php echo sanitize($edu['school']); ?></strong>
              <span class="muted"><?php echo sanitize($edu['year']); ?></span>
            </div>
            <div class="actions">
              <button class="btn btn-ghost edit-btn"
                data-id="<?php echo $edu['id']; ?>"
                data-school="<?php echo sanitize($edu['school']); ?>"
                data-degree="<?php echo sanitize($edu['degree']); ?>"
                data-year="<?php echo sanitize($edu['year']); ?>"
                data-certification_name="<?php echo sanitize($edu['certification_name']); ?>"
                data-issuer="<?php echo sanitize($edu['issuer']); ?>"
                data-summary="<?php echo sanitize($edu['summary']); ?>">Edit</button>
              <button class="btn btn-ghost danger delete-btn" data-id="<?php echo $edu['id']; ?>" data-endpoint="api/education.php">Delete</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </aside>

  <script src="js/dashboard.js"></script>
</body>
</html>



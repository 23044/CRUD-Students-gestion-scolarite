<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier un étudiant</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background-color: #f5f5f5;
    }
    .container {
      max-width: 600px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    h1 {
      color: #333;
      margin-bottom: 20px;
    }
    .student-info {
      background-color: #e7f3ff;
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 4px;
      border-left: 4px solid #007bff;
    }
    .form-group {
      margin-bottom: 15px;
    }
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
      color: #333;
    }
    .required {
      color: red;
    }
    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="date"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-sizing: border-box;
    }
    input:focus {
      outline: none;
      border-color: #007bff;
    }
    .btn {
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 4px;
      cursor: pointer;
      border: none;
      display: inline-block;
      margin-right: 10px;
    }
    .btn-primary {
      background-color: #007bff;
      color: white;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
    .btn-secondary {
      background-color: #6c757d;
      color: white;
    }
    .btn-secondary:hover {
      background-color: #545b62;
    }
    .btn-danger {
      background-color: #dc3545;
      color: white;
    }
    .btn-danger:hover {
      background-color: #c82333;
    }
    .alert {
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 4px;
    }
    .alert-danger {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
    .form-actions {
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #ddd;
    }
    .extra-actions {
      margin-top: 15px;
      padding-top: 15px;
      border-top: 1px solid #eee;
      font-size: 14px;
      color: #666;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Modifier un étudiant</h1>
  
  <div class="student-info">
    <strong>Étudiant:</strong> <?php echo htmlspecialchars($student->prenom . ' ' . $student->nom); ?> 
    <span style="background: #007bff; color: white; padding: 2px 6px; border-radius: 3px; font-size: 12px;">
      ID: <?php echo $student->id; ?>
    </span>
  </div>
  
  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
      ✗ <?php echo $this->session->flashdata('error'); ?>
    </div>
  <?php endif; ?>

  <form method="post" action="<?php echo site_url('students/update/'.$student->id); ?>">
    <div class="form-group">
      <label for="matricule">
        Matricule <span class="required">*</span>
      </label>
      <input type="text" 
             id="matricule" 
             name="matricule" 
             required 
             value="<?php echo htmlspecialchars($student->matricule); ?>"
             placeholder="Ex: MAT2024001"
             maxlength="20">
    </div>

    <div class="form-group">
      <label for="nom">
        Nom <span class="required">*</span>
      </label>
      <input type="text" 
             id="nom" 
             name="nom" 
             required 
             value="<?php echo htmlspecialchars($student->nom); ?>"
             placeholder="Ex: Dupont"
             maxlength="50">
    </div>

    <div class="form-group">
      <label for="prenom">
        Prénom <span class="required">*</span>
      </label>
      <input type="text" 
             id="prenom" 
             name="prenom" 
             required 
             value="<?php echo htmlspecialchars($student->prenom); ?>"
             placeholder="Ex: Jean"
             maxlength="50">
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" 
             id="email" 
             name="email" 
             value="<?php echo htmlspecialchars($student->email); ?>"
             placeholder="ex: jean.dupont@email.com"
             maxlength="100">
    </div>

    <div class="form-group">
      <label for="telephone">Téléphone</label>
      <input type="tel" 
             id="telephone" 
             name="telephone" 
             value="<?php echo htmlspecialchars($student->telephone); ?>"
             placeholder="Ex: 0612345678"
             maxlength="20">
    </div>

    <div class="form-group">
      <label for="date_naissance">Date de naissance</label>
      <input type="date" 
             id="date_naissance" 
             name="date_naissance"
             value="<?php echo htmlspecialchars($student->date_naissance); ?>"
             max="<?php echo date('Y-m-d'); ?>">
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">
        Mettre à jour
      </button>
      <a href="<?php echo site_url('students'); ?>" class="btn btn-secondary">
        Retour
      </a>
    </div>
  </form>

  <div class="extra-actions">
    <div style="display: flex; justify-content: space-between; align-items: center;">
      <span>Dernière modification: <?php echo date('d/m/Y H:i'); ?></span>
      <button class="btn btn-danger" 
              onclick="confirmDelete(<?php echo $student->id; ?>)">
        Supprimer cet étudiant
      </button>
    </div>
  </div>
</div>

<script>
document.getElementById('matricule').addEventListener('input', function(e) {
  this.value = this.value.toUpperCase();
});

function confirmDelete(id) {
  if(confirm('⚠️ ATTENTION: Cette action est irréversible !\n\nÊtes-vous sûr de vouloir supprimer définitivement cet étudiant ?\n\n' + 
            'Étudiant: <?php echo htmlspecialchars($student->prenom . ' ' . $student->nom); ?>')) {
    window.location.href = '<?php echo site_url('students/delete/'); ?>' + id;
  }
}
</script>

</body>
</html>

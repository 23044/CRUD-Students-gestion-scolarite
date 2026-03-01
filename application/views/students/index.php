<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestion des étudiants</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 20px;
      background-color: #f5f5f5;
    }
    .container {
      max-width: 1200px;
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
    .btn {
      padding: 8px 16px;
      text-decoration: none;
      border-radius: 4px;
      cursor: pointer;
      border: none;
      display: inline-block;
    }
    .btn-primary {
      background-color: #007bff;
      color: white;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
    .btn-edit {
      background-color: #28a745;
      color: white;
      padding: 4px 8px;
      font-size: 12px;
      margin-right: 4px;
    }
    .btn-delete {
      background-color: #dc3545;
      color: white;
      padding: 4px 8px;
      font-size: 12px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #f8f9fa;
      font-weight: bold;
    }
    tr:hover {
      background-color: #f5f5f5;
    }
    .alert {
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 4px;
    }
    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }
    .alert-danger {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
    .empty-state {
      text-align: center;
      padding: 40px;
      color: #666;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Gestion des étudiants</h1>
  
  <a href="<?php echo site_url('students/create'); ?>" class="btn btn-primary">
    ➕ Ajouter un étudiant
  </a>

  <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
      ✓ <?php echo $this->session->flashdata('success'); ?>
    </div>
  <?php endif; ?>

  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
      ✗ <?php echo $this->session->flashdata('error'); ?>
    </div>
  <?php endif; ?>

  <?php if(empty($students)): ?>
    <div class="empty-state">
      <p>Aucun étudiant trouvé</p>
      <a href="<?php echo site_url('students/create'); ?>" class="btn btn-primary">
        Ajouter le premier étudiant
      </a>
    </div>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Matricule</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($students as $s): ?>
          <tr>
            <td><?php echo $s->id; ?></td>
            <td><?php echo htmlspecialchars($s->matricule); ?></td>
            <td><?php echo htmlspecialchars($s->nom); ?></td>
            <td><?php echo htmlspecialchars($s->prenom); ?></td>
            <td><?php echo htmlspecialchars($s->email); ?></td>
            <td><?php echo htmlspecialchars($s->telephone); ?></td>
            <td>
              <a href="<?php echo site_url('students/edit/'.$s->id); ?>" class="btn btn-edit">
                Modifier
              </a>
              <a href="<?php echo site_url('students/delete/'.$s->id); ?>" 
                 class="btn btn-delete"
                 onclick="return confirm('Supprimer cet étudiant ?')">
                Supprimer
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    
    <p style="margin-top: 20px; color: #666;">
      Total: <?php echo count($students); ?> étudiant(s)
    </p>
  <?php endif; ?>
</div>

</body>
</html>

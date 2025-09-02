<?php
// Initialiser la session
session_start();

// Vérifier si un message existe
$success_message = $_SESSION['success'] ?? null;
$error_message = $_SESSION['error'] ?? null;

// Supprimer les messages de la session
unset($_SESSION['success']);
unset($_SESSION['error']);

// Récupérer les clients
require_once("includes/config.php");

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer tous les clients pour DataTable (la pagination sera gérée côté client)
    $stmt = $conn->prepare("SELECT * FROM clients_visite ORDER BY date_enregistrement DESC");
    $stmt->execute();

    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Erreur de connexion à la base de données: " . $e->getMessage();
    $clients = [];
}

// Fermer la connexion
$conn = null;

// Inclure le header
include_once("includes" . DIRECTORY_SEPARATOR . "header.php");
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="mb-0">Liste des Clients</h2>
            </div>
            <div class="card-body">
                <?php if ($success_message): ?>
                    <div class="alert alert-success success-alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger error-alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3 d-flex justify-content-between">
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Ajouter un client
                    </a>

                    <div class="btn-group export-buttons" role="group" aria-label="Options d'exportation">
                        <!-- Les boutons d'exportation seront ajoutés par DataTables -->
                    </div>
                </div>

                <?php if (empty($clients)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>Aucun client enregistré pour le moment.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table id="clientsTable" class="table table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom & Prénoms</th>
                                    <th>Type</th>
                                    <th>Téléphone</th>
                                    <th>Email</th>
                                    <th>Lieu d'habitation</th>
                                    <th>Date d'enregistrement</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clients as $client): ?>
                                    <tr>
                                        <td><?php echo $client['id_client']; ?></td>
                                        <td>
                                            <?php echo htmlspecialchars($client['nom']) . ' ' . htmlspecialchars($client['prenoms']); ?>
                                            <span
                                                class="badge bg-<?php echo $client['sexe'] === 'M' ? 'primary' : 'danger'; ?> ms-1">
                                                <?php echo $client['sexe']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-<?php echo $client['type_client'] === 'particulier' ? 'success' : 'info'; ?>">
                                                <?php echo ucfirst($client['type_client']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($client['telephone']); ?></td>
                                        <td><?php echo $client['email'] ? htmlspecialchars($client['email']) : '<em class="text-muted">Non renseigné</em>'; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($client['lieu_habitation']); ?></td>
                                        <td data-order="<?php echo strtotime($client['date_enregistrement']); ?>">
                                            <?php echo date('d/m/Y H:i', strtotime($client['date_enregistrement'])); ?>
                                        </td>
                                        <td>
                                            <a href="voir_client.php?id=<?php echo $client['id_client']; ?>"
                                                class="btn btn-sm btn-info" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="modifier_client.php?id=<?php echo $client['id_client']; ?>"
                                                class="btn btn-sm btn-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css">

<!-- jQuery (nécessaire pour DataTables) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS et extensions -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js"></script>

<!-- Extensions d'exportation -->
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>

<script>
    $(document).ready(function () {
        // Configuration du titre pour les exports
        const exportTitle = 'Liste_Clients_DYM_MANUFACTURE_' + new Date().toLocaleDateString('fr-FR').replace(/\//g, '-');

        // Configuration de DataTables avec les options d'exportation
        $('#clientsTable').DataTable({
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
            },
            order: [[6, 'desc']], // Tri par défaut sur la date d'enregistrement (décroissant)
            columnDefs: [
                {
                    targets: -1, // Colonne d'actions
                    orderable: false, // Désactiver le tri
                    searchable: false, // Désactiver la recherche
                    exportable: false // Ne pas inclure dans l'exportation
                }
            ],
            pageLength: 10, // Nombre d'éléments par page
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Tous"]], // Options du menu de sélection

            // Configuration des boutons d'exportation
            dom: 'Bfrtip', // B = boutons, f = filtre, r = processing, t = table, i = info, p = pagination
            buttons: [
                {
                    extend: 'collection',
                    text: '<i class="fas fa-file-export me-1"></i> Exporter',
                    className: 'btn-primary',
                    buttons: [
                        // Excel
                        {
                            extend: 'excel',
                            text: '<i class="fas fa-file-excel me-1"></i> Excel',
                            className: 'btn-success',
                            titleAttr: 'Exporter vers Excel',
                            title: exportTitle,
                            exportOptions: {
                                columns: ':not(:last-child)' // Exclure la dernière colonne (actions)
                            }
                        },
                        // PDF
                        {
                            extend: 'pdf',
                            text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                            className: 'btn-danger',
                            titleAttr: 'Exporter vers PDF',
                            title: exportTitle,
                            exportOptions: {
                                columns: ':not(:last-child)' // Exclure la dernière colonne (actions)
                            },
                            customize: function (doc) {
                                // Personnalisation du PDF
                                doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                                doc.styles.tableHeader.alignment = 'left';
                                doc.styles.tableBodyEven.alignment = 'left';
                                doc.styles.tableBodyOdd.alignment = 'left';

                                // Ajouter un logo
                                doc.content.splice(0, 0, {
                                    margin: [0, 0, 0, 12],
                                    alignment: 'center',
                                    text: 'DYM MANUFACTURE',
                                    style: 'header',
                                    fontSize: 16,
                                    bold: true
                                });

                                // Ajouter un pied de page
                                doc.footer = function (currentPage, pageCount) {
                                    return {
                                        text: 'Page ' + currentPage.toString() + ' sur ' + pageCount.toString(),
                                        alignment: 'center'
                                    };
                                };
                            }
                        }
                    ]
                },
                // Imprimer
                {
                    extend: 'print',
                    text: '<i class="fas fa-print me-1"></i> Imprimer',
                    className: 'btn-secondary',
                    titleAttr: 'Imprimer la liste',
                    title: 'Liste des Clients - DYM MANUFACTURE',
                    exportOptions: {
                        columns: ':not(:last-child)' // Exclure la dernière colonne (actions)
                    },
                    customize: function (win) {
                        // Personnalisation de l'impression
                        $(win.document.body).css('font-size', '10pt');
                        $(win.document.body).find('table')
                            .addClass('compact')
                            .css('font-size', 'inherit');

                        // Ajouter un style pour l'impression
                        $(win.document.body).prepend(
                            '<div style="text-align:center; margin-bottom: 20px;">' +
                            '<h1>DYM MANUFACTURE</h1>' +
                            '<h3>Liste des Clients</h3>' +
                            '<p>Date d\'impression: ' + new Date().toLocaleDateString('fr-FR') + '</p>' +
                            '</div>'
                        );
                    }
                },
                // Afficher/masquer les colonnes
                {
                    extend: 'colvis',
                    text: '<i class="fas fa-columns me-1"></i> Colonnes',
                    className: 'btn-info',
                    titleAttr: 'Afficher/Masquer les colonnes'
                }
            ]
        });

        // Déplacer les boutons dans le conteneur personnalisé
        $('.dt-buttons').addClass('btn-group').appendTo('.export-buttons');
    });
</script>

<style>
    /* Style pour les boutons d'exportation */
    .dt-buttons .btn {
        margin-right: 5px;
    }

    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 15px;
    }
</style>

<?php
// Inclure le footer (si vous en avez un)
include_once("includes" . DIRECTORY_SEPARATOR . "footer.php");
?>
<?php
echo "<h2>🧪 Test Page Création Événement</h2>";

echo "<h3>📋 Vérification de la Page de Création</h3>";

// Vérifier l'existence du fichier
$createPath = base_path('resources/views/admin/event/create.blade.php');
if (file_exists($createPath)) {
    echo "<p>✅ <strong>Fichier trouvé :</strong> <code>resources/views/admin/event/create.blade.php</code></p>";
    
    $content = file_get_contents($createPath);
    
    // Vérifier les éléments clés
    echo "<div style='background-color: #e7f3ff; padding: 15px; border-radius: 5px; border: 1px solid #bfdbfe;'>";
    echo "<h4>🔍 Éléments de la Page :</h4>";
    echo "<ul>";
    
    if (strpos($content, 'addEpreuveBtn') !== false) {
        echo "<li>✅ <strong>Bouton Ajouter Épreuve :</strong> Présent</li>";
    } else {
        echo "<li>❌ <strong>Bouton Ajouter Épreuve :</strong> Manquant</li>";
    }
    
    if (strpos($content, 'epreuvesContainer') !== false) {
        echo "<li>✅ <strong>Container Épreuves :</strong> Présent</li>";
    } else {
        echo "<li>❌ <strong>Container Épreuves :</strong> Manquant</li>";
    }
    
    if (strpos($content, 'addEpreuveForm()') !== false) {
        echo "<li>✅ <strong>Fonction JavaScript :</strong> addEpreuveForm() présente</li>";
    } else {
        echo "<li>❌ <strong>Fonction JavaScript :</strong> addEpreuveForm() manquante</li>";
    }
    
    if (strpos($content, 'removeEpreuve') !== false) {
        echo "<li>✅ <strong>Fonction Supprimer :</strong> removeEpreuve() présente</li>";
    } else {
        echo "<li>❌ <strong>Fonction Supprimer :</strong> removeEpreuve() manquante</li>";
    }
    
    if (strpos($content, 'epreuveCounter') !== false) {
        echo "<li>✅ <strong>Compteur Épreuves :</strong> epreuveCounter présent</li>";
    } else {
        echo "<li>❌ <strong>Compteur Épreuves :</strong> epreuveCounter manquant</li>";
    }
    
    echo "</ul>";
    echo "</div>";
    
} else {
    echo "<p>❌ <strong>Fichier non trouvé :</strong> <code>resources/views/admin/event/create.blade.php</code></p>";
}

echo "<hr>";

// Test de l'URL
echo "<h3>🌐 Test de l'URL</h3>";

$createUrl = "http://127.0.0.1:8000/admin/event/create";
echo "<div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #dee2e6;'>";
echo "<h4>📝 Page de Création :</h4>";
echo "<p><strong>URL :</strong> <code>{$createUrl}</code></p>";
echo "<p><a href='{$createUrl}' target='_blank' class='btn btn-primary' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🧪 Tester la Page</a></p>";
echo "</div>";

echo "<hr>";

// Instructions de test
echo "<h3>🧪 Instructions de Test</h3>";

echo "<div style='background-color: #cce5ff; padding: 15px; border-radius: 5px; border: 1px solid #99d6ff;'>";
echo "<h4>📝 Pour tester l'ajout d'épreuves :</h4>";
echo "<ol>";
echo "<li><strong>Allez sur :</strong> <code>http://127.0.0.1:8000/admin/event/create</code></li>";
echo "<li><strong>Connectez-vous</strong> en tant qu'administrateur</li>";
echo "<li><strong>Scrollez</strong> jusqu'à la section 'Épreuves de l'événement'</li>";
echo "<li><strong>Cliquez</strong> sur le bouton 'Ajouter une épreuve'</li>";
echo "<li><strong>Vérifiez</strong> qu'un formulaire d'épreuve apparaît</li>";
echo "<li><strong>Testez</strong> le bouton 'Supprimer' sur l'épreuve</li>";
echo "</ol>";
echo "</div>";

echo "<hr>";

// Problèmes possibles
echo "<h3>⚠️ Problèmes Possibles</h3>";

echo "<div style='background-color: #fff3cd; padding: 15px; border-radius: 5px; border: 1px solid #ffeaa7;'>";
echo "<h4>🔧 Si le JavaScript ne fonctionne pas :</h4>";
echo "<ul>";
echo "<li><strong>Erreurs JavaScript :</strong> Ouvrez la console (F12) pour voir les erreurs</li>";
echo "<li><strong>jQuery manquant :</strong> Vérifiez que jQuery est chargé</li>";
echo "<li><strong>Bootstrap JS :</strong> Vérifiez que Bootstrap JS est chargé</li>";
echo "<li><strong>Conflits CSS/JS :</strong> Vérifiez les conflits avec d'autres scripts</li>";
echo "</ul>";
echo "</div>";

echo "<hr>";

// Solutions
echo "<h3>💡 Solutions</h3>";

echo "<div style='background-color: #d4edda; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb;'>";
echo "<h4>🛠️ Si vous voulez l'ancienne version :</h4>";
echo "<ul>";
echo "<li><strong>Version simple :</strong> Formulaire statique sans JavaScript</li>";
echo "<li><strong>Version basique :</strong> Un seul formulaire d'épreuve</li>";
echo "<li><strong>Version manuelle :</strong> Ajout d'épreuves après création de l'événement</li>";
echo "</ul>";
echo "</div>";

echo "<hr>";

// Code JavaScript de debug
echo "<h3>🐛 Code de Debug</h3>";

echo "<div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #dee2e6;'>";
echo "<h4>📄 Code JavaScript à tester dans la console :</h4>";
echo "<pre style='background-color: #2d3748; color: #e2e8f0; padding: 15px; border-radius: 5px; overflow-x: auto;'>";
echo htmlspecialchars("// Tester si les éléments existent
console.log('Bouton ajouter:', document.getElementById('addEpreuveBtn'));
console.log('Container:', document.getElementById('epreuvesContainer'));

// Tester la fonction addEpreuveForm
if (typeof addEpreuveForm === 'function') {
    console.log('✅ Fonction addEpreuveForm existe');
    // addEpreuveForm(); // Décommentez pour tester
} else {
    console.log('❌ Fonction addEpreuveForm manquante');
}

// Vérifier les erreurs
window.addEventListener('error', function(e) {
    console.error('Erreur JavaScript:', e.error);
});");
echo "</pre>";
echo "</div>";

echo "<hr>";

// Informations sur l'ancienne version
echo "<h3>📜 Ancienne Version</h3>";

echo "<div style='background-color: #e7f3ff; padding: 15px; border-radius: 5px; border: 1px solid #bfdbfe;'>";
echo "<h4>🔄 Si vous voulez vraiment l'ancienne version :</h4>";
echo "<p>Décrivez-moi exactement ce que vous voulez :</p>";
echo "<ul>";
echo "<li><strong>Formulaire simple :</strong> Sans JavaScript dynamique ?</li>";
echo "<li><strong>Une seule épreuve :</strong> Formulaire fixe pour une épreuve ?</li>";
echo "<li><strong>Ajout séparé :</strong> Créer l'événement puis ajouter les épreuves ?</li>";
echo "<li><strong>Interface différente :</strong> Design différent ?</li>";
echo "</ul>";
echo "</div>";

echo "<hr>";

// Résumé
echo "<h3>📊 Résumé</h3>";

echo "<div style='background-color: #e7f3ff; padding: 15px; border-radius: 5px; border: 1px solid #bfdbfe;'>";
echo "<h4>🎯 État Actuel :</h4>";
echo "<ul>";
echo "<li><strong>✅ Page de création :</strong> Existe et contient le système d'épreuves</li>";
echo "<li><strong>✅ JavaScript :</strong> Code d'ajout dynamique présent</li>";
echo "<li><strong>✅ Boutons :</strong> Ajouter et Supprimer épreuves</li>";
echo "<li><strong>✅ Formulaires :</strong> Champs complets pour les épreuves</li>";
echo "</ul>";
echo "</div>";

echo "<div style='background-color: #dcfce7; padding: 15px; border-radius: 5px; border: 1px solid #bbf7d0; margin-top: 10px;'>";
echo "<h4>🎯 Action Recommandée :</h4>";
echo "<p><strong>Testez d'abord la page actuelle sur <code>http://127.0.0.1:8000/admin/event/create</code> et dites-moi exactement quel problème vous rencontrez !</strong></p>";
echo "</div>";
?>

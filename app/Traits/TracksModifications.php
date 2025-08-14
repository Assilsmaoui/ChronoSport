<?php

namespace App\Traits;

use App\Models\ModificationHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait TracksModifications
{
    /**
     * Boot the trait
     */
    protected static function bootTracksModifications()
    {
        // Enregistrer lors de la création
        static::created(function ($model) {
            $model->logModification('create', [], $model->getAttributes());
        });

        // Enregistrer lors de la mise à jour
        static::updated(function ($model) {
            $model->logModification('update', $model->getOriginal(), $model->getAttributes());
        });

        // Enregistrer lors de la suppression
        static::deleted(function ($model) {
            $model->logModification('delete', $model->getAttributes(), []);
        });
    }

    /**
     * Enregistrer une modification dans l'historique
     */
    public function logModification($action, $oldValues = [], $newValues = [], $description = null)
    {
        // Vérifier qu'un utilisateur est connecté
        if (!Auth::check()) {
            return;
        }

        $user = Auth::user();

        // Filtrer les champs sensibles
        $filteredOldValues = $this->filterSensitiveFields($oldValues);
        $filteredNewValues = $this->filterSensitiveFields($newValues);

        // Générer une description automatique si non fournie
        if (!$description) {
            $description = $this->generateDescription($action);
        }

        ModificationHistory::create([
            'model_type' => get_class($this),
            'model_id' => $this->id,
            'action' => $action,
            'old_values' => $filteredOldValues,
            'new_values' => $filteredNewValues,
            'description' => $description,
            'user_id' => $user->id,
            'user_name' => $user->prenom . ' ' . $user->nom,
            'user_role' => $user->role,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent()
        ]);
    }

    /**
     * Filtrer les champs sensibles
     */
    protected function filterSensitiveFields($values)
    {
        $sensitiveFields = ['password', 'remember_token', 'email_verified_at'];
        
        if (is_array($values)) {
            return array_diff_key($values, array_flip($sensitiveFields));
        }
        
        return $values;
    }

    /**
     * Générer une description automatique
     */
    protected function generateDescription($action)
    {
        $modelName = class_basename($this);
        $modelId = $this->id ?? 'nouveau';
        
        $descriptions = [
            'create' => "Création d'un(e) {$modelName} (ID: {$modelId})",
            'update' => "Modification d'un(e) {$modelName} (ID: {$modelId})",
            'delete' => "Suppression d'un(e) {$modelName} (ID: {$modelId})"
        ];

        return $descriptions[$action] ?? "Action {$action} sur {$modelName} (ID: {$modelId})";
    }

    /**
     * Obtenir l'historique des modifications pour ce modèle
     */
    public function modificationHistory()
    {
        return ModificationHistory::where('model_type', get_class($this))
                                 ->where('model_id', $this->id)
                                 ->orderBy('created_at', 'desc')
                                 ->get();
    }

    /**
     * Enregistrer une modification personnalisée
     */
    public function logCustomModification($description, $details = [])
    {
        if (!Auth::check()) {
            return;
        }

        $user = Auth::user();

        ModificationHistory::create([
            'model_type' => get_class($this),
            'model_id' => $this->id,
            'action' => 'custom',
            'old_values' => [],
            'new_values' => $details,
            'description' => $description,
            'user_id' => $user->id,
            'user_name' => $user->prenom . ' ' . $user->nom,
            'user_role' => $user->role,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent()
        ]);
    }
}

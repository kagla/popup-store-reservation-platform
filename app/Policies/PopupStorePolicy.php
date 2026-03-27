<?php
namespace App\Policies;
use App\Models\PopupStore;
use App\Models\User;

class PopupStorePolicy
{
    public function viewAny(User $user): bool { return $user->isAdmin(); }
    public function view(User $user, PopupStore $popupStore): bool { return true; }
    public function create(User $user): bool { return $user->isAdmin(); }
    public function update(User $user, PopupStore $popupStore): bool { return $user->isAdmin(); }
    public function delete(User $user, PopupStore $popupStore): bool { return $user->isAdmin(); }
}

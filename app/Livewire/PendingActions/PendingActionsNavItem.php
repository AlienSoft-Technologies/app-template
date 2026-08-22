<?php

namespace App\Livewire\PendingActions;

use App\Models\Organisation;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

final class PendingActionsNavItem extends Component
{
    public Organisation $organisation;

    #[On('pending-actions-updated')]
    public function refresh(): void {}

    public function render(): View
    {
        return view('livewire.pending-actions.pending-actions-nav-item', [
            'pendingActionsCount' => auth()->user()?->pendingActionsCount() ?? 0,
        ]);
    }
}

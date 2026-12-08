@php
    $personnel = $agents->map(fn ($u) => [
        'id' => (int) $u->id,
        'nom' => $u->nom_complet,
        'poste' => $u->poste ?? '',
        'direction' => $u->direction ?? '',
        'matricule' => $u->matricule ?? '',
    ])->values();

    if (old('equipe_envoyee')) {
        $equipeInitiale = collect(old('membres', []))
            ->map(fn ($m) => [
                'user_id' => (int) ($m['user_id'] ?? 0),
                'role' => $m['role_dans_mission'] ?? '',
                'chef' => filter_var($m['est_chef_mission'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ])
            ->filter(fn ($m) => $m['user_id'] > 0)
            ->unique('user_id')
            ->values();
    } elseif (isset($mission)) {
        $equipeInitiale = $mission->membres
            ->filter(fn ($m) => $m->user_id)
            ->map(fn ($m) => [
                'user_id' => (int) $m->user_id,
                'role' => $m->role_dans_mission ?? '',
                'chef' => (bool) $m->est_chef_mission,
            ])
            ->values();
    } else {
        $equipeInitiale = collect();
    }
@endphp

<script>
    function equipeMission(personnel, equipe) {
        return {
            recherche: '',
            personnel: personnel || [],
            equipe: equipe || [],
            filtre() {
                const q = this.recherche.toLowerCase().trim();
                if (!q) return this.personnel;
                return this.personnel.filter((p) =>
                    [p.nom, p.poste, p.direction, p.matricule].join(' ').toLowerCase().includes(q)
                );
            },
            estSelectionne(id) {
                return this.equipe.some((m) => m.user_id === id);
            },
            toggle(p) {
                const i = this.equipe.findIndex((m) => m.user_id === p.id);
                if (i >= 0) {
                    const etaitChef = this.equipe[i].chef;
                    this.equipe.splice(i, 1);
                    if (etaitChef && this.equipe.length) this.equipe[0].chef = true;
                    return;
                }
                this.equipe.push({
                    user_id: p.id,
                    role: p.poste || '',
                    chef: this.equipe.length === 0,
                });
            },
            retirer(i) {
                const etaitChef = this.equipe[i]?.chef;
                this.equipe.splice(i, 1);
                if (etaitChef && this.equipe.length) this.equipe[0].chef = true;
            },
            definirChef(id) {
                this.equipe.forEach((m) => { m.chef = m.user_id === id; });
            },
            agent(id) {
                return this.personnel.find((p) => p.id === id) || { nom: 'Personnel retiré', poste: '', direction: '', matricule: '' };
            },
            initiales(nom) {
                const parts = (nom || '').trim().split(/\s+/).filter(Boolean);
                return ((parts[0]?.[0] || '') + (parts[1]?.[0] || '')).toUpperCase();
            },
        };
    }
</script>

<div class="card mb-6" x-data="equipeMission(@js($personnel), @js($equipeInitiale))">
    <div class="card-header bg-orange-50 border-orange-200">
        <h2 class="font-semibold text-orange-700 flex items-center gap-2">
            <span class="w-6 h-6 bg-orange-500 text-white rounded-full text-xs flex items-center justify-center font-bold">{{ $numero ?? 3 }}</span>
            Équipe de la mission
        </h2>
        <span class="text-xs font-medium text-orange-600" x-text="equipe.length + ' personne(s)'"></span>
    </div>
    <div class="card-body">
        <input type="hidden" name="equipe_envoyee" value="1">
        <p class="text-xs text-slate-400 mb-4">
            Sélectionnez le personnel concerné par cette mission. Le premier agent coché est proposé comme chef de mission.
        </p>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Personnel</label>
                <input type="search" x-model="recherche" class="form-input mb-3" placeholder="Rechercher par nom, poste, direction…">
                <div class="max-h-80 overflow-y-auto border border-slate-200 rounded-lg divide-y divide-slate-100">
                    <template x-if="personnel.length === 0">
                        <p class="px-4 py-6 text-sm text-slate-400 text-center">Aucun personnel actif.</p>
                    </template>
                    <template x-for="p in filtre()" :key="p.id">
                        <label class="flex items-center gap-3 px-3 py-2.5 cursor-pointer hover:bg-orange-50/60">
                            <input type="checkbox" class="rounded border-slate-300 text-orange-500 focus:ring-orange-400"
                                   :checked="estSelectionne(p.id)" @change="toggle(p)">
                            <span class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 text-xs font-semibold flex items-center justify-center flex-shrink-0"
                                  x-text="initiales(p.nom)"></span>
                            <span class="min-w-0">
                                <span class="block text-sm font-medium text-slate-800 truncate" x-text="p.nom"></span>
                                <span class="block text-xs text-slate-400 truncate"
                                      x-text="[p.poste, p.direction].filter(Boolean).join(' · ') || p.matricule || '—'"></span>
                            </span>
                        </label>
                    </template>
                    <template x-if="personnel.length && filtre().length === 0">
                        <p class="px-4 py-6 text-sm text-slate-400 text-center">Aucun agent ne correspond à cette recherche.</p>
                    </template>
                </div>
            </div>

            <div>
                <label class="form-label">Membres sélectionnés</label>
                <div class="space-y-3" x-show="equipe.length">
                    <template x-for="(m, i) in equipe" :key="m.user_id">
                        <div class="border border-slate-200 rounded-lg p-3 bg-slate-50/60">
                            <input type="hidden" :name="`membres[${i}][user_id]`" :value="m.user_id">
                            <input type="hidden" :name="`membres[${i}][est_chef_mission]`" :value="m.chef ? 1 : 0">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate" x-text="agent(m.user_id).nom"></p>
                                    <p class="text-xs text-slate-400 truncate"
                                       x-text="[agent(m.user_id).poste, agent(m.user_id).direction].filter(Boolean).join(' · ')"></p>
                                </div>
                                <button type="button" @click="retirer(i)" class="text-red-400 hover:text-red-600" title="Retirer">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <input type="text" :name="`membres[${i}][role_dans_mission]`" x-model="m.role"
                                   class="form-input text-sm mb-2" placeholder="Rôle dans la mission" maxlength="150">
                            <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                                <input type="radio" class="text-orange-500 focus:ring-orange-400"
                                       :checked="m.chef" @change="definirChef(m.user_id)">
                                Chef de mission
                            </label>
                        </div>
                    </template>
                </div>
                <div x-show="!equipe.length" class="border border-dashed border-slate-300 rounded-lg px-4 py-8 text-center text-sm text-slate-400">
                    Cochez le personnel concerné dans la liste.
                </div>
            </div>
        </div>
    </div>
</div>

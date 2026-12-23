<div x-show="step === 4" x-cloak x-transition:enter="transition ease-out duration-300" class="space-y-10 pt-8">
    <div class="max-w-3xl mx-auto space-y-10 px-4">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight mt-1">IV. Biología de la especie</h2>
        </div>
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200/80 space-y-6">
            <div>
                <h3 class="text-[22px] font-bold text-slate-700 tracking-tight flex items-center">1. Ciclo biológico</h3>
            </div>

            <div class="space-y-3">
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Tipo de ciclo</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <template x-for="opcion in ['Haploide', 'Diploide', 'Haplo-diploide']" :key="opcion">
                        <label
                            @click="form.tipoCiclo = opcion"
                            class="flex items-center gap-3.5 p-4 rounded-2xl cursor-pointer border-2 transition-all select-none"
                            :class="form.tipoCiclo === opcion
                                ? 'border-indigo-600 bg-indigo-50/50 shadow-sm shadow-indigo-100'
                                : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60'">
                            <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all shrink-0"
                                :class="form.tipoCiclo === opcion ? 'border-indigo-600 bg-white' : 'border-slate-300 bg-white'">
                                <div class="w-2.5 h-2.5 rounded-full bg-indigo-600 transition-transform"
                                    :class="form.tipoCiclo === opcion ? 'scale-100' : 'scale-0'"></div>
                            </div>
                            <input type="radio" x-model="form.tipoCiclo" :value="opcion" class="sr-only">
                            <span class="text-sm font-bold"
                                :class="form.tipoCiclo === opcion ? 'text-indigo-950 font-black' : 'text-slate-700'"
                                x-text="opcion"></span>
                        </label>
                    </template>
                </div>
            </div>

            <div class="space-y-2 pt-2">
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">
                    <span>Aspectos relevantes del ciclo de vida</span>
                </label>
                <textarea id="tiny-aspectos" x-model="form.aspectos" class="w-full rounded-2xl border border-slate-200 p-4 text-sm bg-slate-50/50" placeholder="Aspectos relevantes del ciclo de vida"></textarea>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200/80 space-y-6">
            <h3 class="text-[22px] font-bold text-slate-700 tracking-tight flex items-center">2. Uso del hábitat</h3>

            <div x-show="form.Reino === 'Animalia'" class="space-y-2">
                <label class="text-sm font-bold text-slate-700">Uso del hábitat</label>
                <textarea id="tiny-uso-habitat" x-model="form.uso_habitat" class="w-full rounded-2xl border border-slate-200 p-4 text-sm bg-slate-50/50" placeholder="Uso del hábitat"></textarea>
            </div>

            <div x-show="form.Reino === 'Plantae'" class="grid grid-cols-1 gap-6">
                <div>
                    <label class="text-sm font-bold text-slate-700 block mb-2">a) Hábito</label>
                    @include('components.multi-select', [
                        'model' => 'form.habito_planta',
                        'options' => 'habitoOptions',
                        'placeholder' => 'Selecciona hábito(s)...'
                    ])
                </div>
                <div>
                    <label class="text-sm font-bold text-slate-700 block mb-2">b) Forma de vida</label>
                    @include('components.multi-select', [
                        'model' => 'form.forma_vida_planta',
                        'options' => 'formaVidaOptions',
                        'placeholder' => 'Selecciona forma(s) de vida...'
                    ])
                </div>
            </div>

            <div x-show="form.Reino !== 'Animalia' && form.Reino !== 'Plantae'">
                <label class="text-sm font-bold text-slate-700 block mb-2">a) Forma de vida</label>
                @include('components.multi-select', [
                    'model' => 'form.forma_vida_otros',
                    'options' => 'formaVidaOptions',
                    'placeholder' => 'Selecciona forma(s) de vida...'
                ])
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200/80 space-y-6">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="text-[22px] font-bold text-slate-700 tracking-tight flex items-center mb-2">3. Alimentación</label>
                    @include('components.multi-select', [
                        'model' => 'form.alimentacion',
                        'options' => 'alimentacionOptions',
                        'placeholder' => 'Selecciona alimentación...'
                    ])
                </div>
                <div>
                    <label class="text-[22px] font-bold text-slate-700 tracking-tight flex items-center mb-2">4. Estrategia trófica</label>
                    @include('components.multi-select', [
                        'model' => 'form.estrategia_trofica',
                        'options' => 'estrategiaTroficaOptions',
                        'placeholder' => 'Selecciona estrategia(s) trófica(s)...'
                    ])
                </div>
                <div class="space-y-2 pt-2 border-t border-slate-100">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">
                        Información adicional de alimentación y estrategia trófica
                    </label>
                    <textarea id="tiny-alimentacion-ia" x-model="form.alimentacion_ia" class="w-full rounded-2xl border border-slate-200 p-4 text-sm bg-slate-50/50" placeholder="Información adicional sobre alimentación y estrategia trófica..."></textarea>
                </div>
            </div>
        </div>

        <div x-show="form.Reino === 'Animalia'" class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200/80 space-y-8">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-[22px] font-bold text-slate-700 tracking-tight flex items-center">5. Conducta</h3>
            </div>

            <div class="space-y-2">
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">a) Características conductuales</label>
                <textarea id="tiny-caracteristicas-conductuales" x-model="form.caracteristicas_conductuales" class="w-full rounded-2xl border border-slate-200 p-4 text-sm bg-slate-50/50" placeholder="Características conductuales"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">b) Estatus migratorio</label>
                    @include('components.multi-select', [
                        'model' => 'form.estatus_migratorio',
                        'options' => 'migracionOptions',
                        'placeholder' => 'Selecciona estatus migratorio...'
                    ])
                </div>
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">c) Tipo de migración</label>
                    @include('components.multi-select', [
                        'model' => 'form.tipo_migracion',
                        'options' => 'tipoMigracionOptions',
                        'placeholder' => 'Selecciona tipo de migración...'
                    ])
                </div>
            </div>

            <div class="bg-slate-50/70 p-6 rounded-2xl border border-slate-200/80 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label class="text-[22px] font-bold text-slate-700 tracking-tight flex items-center">Localidades y meses de migración</label>
                    <button type="button" @click="agregarLocalidad()"
                        x-show="(form.localidades_migracion || []).length < 10"
                        class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-[16px] font-bold transition-all flex items-center gap-1.5 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        Ingresar
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(loc, index) in form.localidades_migracion" :key="index">
                        <div class="bg-white p-4 rounded-xl border border-slate-200 grid grid-cols-12 items-center gap-2">
                            <div class="col-span-12 md:col-span-4 flex items-center gap-2">
                                <span class="text-xs font-black text-slate-400 shrink-0" x-text="(index + 1) + ')'"></span>
                                <input type="text" x-model="loc.localidad" placeholder="Localidad" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
                            </div>

                            <div class="col-span-12 md:col-span-7 flex items-center justify-between md:justify-start gap-2 text-xs font-bold text-slate-600">
                                <span class="shrink-0">De:</span>
                                <select x-model="loc.mes_inicio" class="w-full px-2 py-2 text-xs border border-slate-200 rounded-lg bg-white">
                                    <option value="">Selecciona...</option>
                                    <template x-for="mes in ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']" :key="mes">
                                        <option :value="mes" x-text="mes"></option>
                                    </template>
                                </select>

                                <span class="shrink-0 px-1">a:</span>
                                <select x-model="loc.mes_fin" class="w-full px-2 py-2 text-xs border border-slate-200 rounded-lg bg-white">
                                    <option value="">Selecciona...</option>
                                    <template x-for="mes in ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']" :key="mes">
                                        <option :value="mes" x-text="mes"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="col-span-12 md:col-span-1 flex justify-end md:justify-center">
                                <button type="button" @click="eliminarLocalidad(index)" x-show="form.localidades_migracion.length > 1"
                                    class="flex items-center justify-center w-11 h-11 rounded-xl bg-rose-50 text-rose-500 hover:bg-rose-100 hover:text-rose-700 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="pt-2">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional de estatus migratorio y tipo de migración</label>
                    <textarea id="tiny-migracion-ia" x-model="form.migracion_ia" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white" placeholder="Información adicional"></textarea>
                </div>
            </div>

            <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <label class="text-[16px] font-bold text-slate-800 tracking-tight flex items-center">
                        d) Periodo de actividad:
                    </label>
                    <div class="flex flex-wrap items-center gap-6">
                        <label class="inline-flex items-center gap-2 cursor-pointer text-sm font-bold text-slate-700">
                            <input type="checkbox" value="diurno" x-model="form.periodo_actividad"
                                class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                            <span>Diurno</span>
                        </label>

                        <label class="inline-flex items-center gap-2 cursor-pointer text-sm font-bold text-slate-700">
                            <input type="checkbox" value="nocturno" x-model="form.periodo_actividad"
                                class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                            <span>Nocturno</span>
                        </label>

                        <label class="inline-flex items-center gap-2 cursor-pointer text-sm font-bold text-slate-700">
                            <input type="checkbox" value="crepuscular" x-model="form.periodo_actividad"
                                class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500">
                            <span>Crepuscular</span>
                        </label>
                    </div>
                </div>

                <div class="space-y-2 pt-3 border-t border-slate-100">
                    <label class="text-[15px] font-bold text-slate-700 tracking-tight flex items-center">
                        Información adicional
                    </label>
                    <textarea id="tiny-periodo-actividad-ia"
                        x-model="form.periodo_actividad_ia"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-medium"
                        placeholder="Información adicional sobre periodo de actividad"></textarea>
                </div>
            </div>

            <div class="p-6 bg-slate-50/70 rounded-2xl border border-slate-200/80 space-y-4">
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">e) Hibernación y Torpor</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-lg">
                    <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-slate-200">
                        <span class="text-sm font-bold text-slate-700">Hibernación</span>
                        <div class="flex items-center gap-3">
                            <label class="flex items-center gap-1.5 cursor-pointer text-xs font-bold">
                                <input type="radio" x-model="form.hibernacion" value="si" class="text-indigo-600 focus:ring-indigo-500"> Sí
                            </label>
                            <label class="flex items-center gap-1.5 cursor-pointer text-xs font-bold">
                                <input type="radio" x-model="form.hibernacion" value="no" class="text-indigo-600 focus:ring-indigo-500"> No
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-slate-200">
                        <span class="text-sm font-bold text-slate-700">Torpor</span>
                        <div class="flex items-center gap-3">
                            <label class="flex items-center gap-1.5 cursor-pointer text-xs font-bold">
                                <input type="radio" x-model="form.torpor" value="si" class="text-indigo-600 focus:ring-indigo-500"> Sí
                            </label>
                            <label class="flex items-center gap-1.5 cursor-pointer text-xs font-bold">
                                <input type="radio" x-model="form.torpor" value="no" class="text-indigo-600 focus:ring-indigo-500"> No
                            </label>
                        </div>
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                    <textarea id="tiny-hibernacion-torpor-ia" x-model="form.hibernacion_torpor_ia" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white" placeholder="Información adicional sobre hibernación o torpor..."></textarea>
                </div>
            </div>

            <div class="space-y-4">
                @include('components.input-rangos', [
                    'label' => 'g) Ámbito hogareño',
                    'modelMin' => 'form.ambito_hogareno_min',
                    'modelMax' => 'form.ambito_hogareno_max',
                    'modelPromedio' => 'form.ambito_hogareno_promedio'
                ])
                <div class="space-y-1 pt-1">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional de ámbito hogareño</label>
                    <textarea id="tiny-ambito-hogareno-ia" x-model="form.ambito_hogareno_ia" placeholder="Información adicional sobre ámbito hogareño..." class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white"></textarea>
                </div>
            </div>

            <div>
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">h) Mecanismos de defensa</label>
                @include('components.multi-select', [
                    'model' => 'form.mecanismos_defensa',
                    'options' => 'mecanismosDefensaOptions',
                    'placeholder' => 'Selecciona mecanismos de defensa...'
                ])
            </div>
            <div>
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">i) Organización social</label>
                @include('components.multi-select', [
                    'model' => 'form.organizacion_social',
                    'options' => 'organizacionSocialOptions',
                    'placeholder' => 'Selecciona organización social...'
                ])
            </div>
        </div>

        <div x-show="form.Reino === 'Plantae'" class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200/80 space-y-10">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-xl font-bold text-slate-800 tracking-tight">5. Reproducción vegetal</h3>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700">a) Generalidades</label>
                <textarea id="tiny-repro-vegetal-gen" x-model="form.descripcion_reproduccion" class="w-full rounded-2xl border border-slate-200 p-4 text-sm bg-slate-50/50 min-h-[80px]" placeholder="Generalidades"></textarea>
            </div>

            <div class="space-y-4">
                <label class="text-sm font-bold text-slate-800 block">b) Tipos de expresión sexual</label>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <span class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">i. Flores</span>
                        @include('components.multi-select', [
                            'model' => 'form.expresion_flores',
                            'options' => 'expresionFloresOptions',
                            'placeholder' => 'Selecciona flores...'
                        ])
                    </div>
                    <div>
                        <span class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">ii. Individuos</span>
                        @include('components.multi-select', [
                            'model' => 'form.expresion_individuos',
                            'options' => 'expresionIndividuosOptions',
                            'placeholder' => 'Selecciona individuos...'
                        ])
                    </div>
                    <div>
                        <span class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">iii. Poblaciones</span>
                        @include('components.multi-select', [
                            'model' => 'form.expresion_poblaciones',
                            'options' => 'expresionPoblacionesOptions',
                            'placeholder' => 'Selecciona poblaciones...'
                        ])
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <div class="flex items-center gap-4 mb-2">
                        <label class="text-sm font-bold text-slate-700 whitespace-nowrap">c) Aislamiento temporal de órganos reproductores</label>
                        <select x-model="form.aislamiento_temporal" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-medium">
                            <option value="">Seleccionar aislamiento...</option>
                            <option value="Dicogamia">Dicogamia</option>
                            <option value="Protandria">Protandria</option>
                            <option value="Protoginia">Protoginia</option>
                            <option value="Hercogamia">Hercogamia</option>
                        </select>
                    </div>
                    <textarea id="tiny-aislamiento-temporal-ia" x-model="form.aislamiento_temporal_ia" placeholder="Aislamiento temporal de órganos reproductores" class="w-full rounded-xl border border-slate-200 p-2.5 text-xs bg-indigo-50/20"></textarea>
                </div>

                <div>
                    <label class="text-sm font-bold text-slate-700 block mb-2">d) Sistemas reproductivos asexuales</label>
                    @include('components.multi-select', [
                        'model' => 'form.sistemas_reproductivos_asexuales',
                        'options' => 'sistemasAsexualesOptions',
                        'placeholder' => 'Selecciona sistema(s)...'
                    ])
                </div>

                <div>
                    <label class="text-sm font-bold text-slate-700 block mb-2">e) Tipo de fecundación</label>
                    @include('components.multi-select', [
                        'model' => 'form.tipo_fecundacion_plantae',
                        'options' => 'fecundacionPlantaeOptions',
                        'placeholder' => 'Selecciona fecundación...'
                    ])
                </div>

                <div>
                    <label class="text-sm font-bold text-slate-700 block mb-2">f) Tipo de polinización</label>
                    @include('components.multi-select', [
                        'model' => 'form.tipo_polinizacion',
                        'options' => 'polinizacionOptions',
                        'placeholder' => 'Selecciona polinización...'
                    ])
                </div>
            </div>

            <div class="p-6 bg-slate-50/70 rounded-2xl border border-slate-200 space-y-6">
                <h4 class="text-base font-bold text-slate-800">g) Floración:</h4>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <div class="flex items-center gap-4 mb-1">
                            <span class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">i. Horario de apertura de la flor</span>
                            <select x-model="form.flor_horario_apertura"
                                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-medium focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                <option value="">Seleccionar horario...</option>
                                <option value="Diurno">Diurno</option>
                                <option value="Crepuscular">Crepuscular</option>
                                <option value="Nocturno">Nocturno</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <span class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">ii. Longevidad de la flor</span>
                        <textarea id="tiny-flor-longevidad" x-model="form.flor_longevidad" placeholder="Longevidad de la flor" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm"></textarea>
                    </div>
                </div>

                <div class="space-y-3">
                    <span class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">iii) Época de floración</span>

                    <div class="overflow-x-auto w-fit shadow-sm rounded-lg border border-slate-300">
                        <table class="border-collapse bg-white text-xs select-none">
                            <thead>
                                <tr class="bg-slate-100 text-slate-700">
                                    <th class="border border-slate-300 w-14 h-8"></th>
                                    <template x-for="m in meses" :key="'h-flor-'+m">
                                        <th class="border border-slate-300 px-2.5 py-1 text-center font-bold text-[11px] w-9" x-text="m"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="border border-slate-300 px-2.5 py-1.5 font-bold text-center bg-slate-50 text-slate-700">
                                        Flor
                                    </td>
                                    <template x-for="m in meses" :key="'td-flor-'+m">
                                        <td @click="toggleMes(form.floracion_meses, m)"
                                            class="border border-slate-300 h-8 text-center font-black text-sm cursor-pointer hover:bg-slate-100 transition-colors"
                                            :class="form.floracion_meses && form.floracion_meses.includes(m) ? 'bg-indigo-50 text-indigo-700' : 'text-transparent'">
                                            <span x-text="(form.floracion_meses && form.floracion_meses.includes(m)) ? 'X' : '-'" :class="(form.floracion_meses && form.floracion_meses.includes(m)) ? 'opacity-100' : 'opacity-0'"></span>
                                        </td>
                                    </template>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="space-y-1 pt-1">
                        <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                        <textarea id="tiny-floracion-ia" x-model="form.floracion_ia" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white min-h-[70px]" placeholder="Información adicional"></textarea>
                    </div>
                </div>

                <div class="pt-2">
                    @include('components.input-rangos', [
                        'label' => 'iv. Cantidad de néctar',
                        'modelMin' => 'form.cantidad_nectar_min',
                        'modelMax' => 'form.cantidad_nectar_max',
                        'modelPromedio' => 'form.cantidad_nectar_promedio'
                    ])
                    <div class="space-y-1 pt-2">
                        <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                        <textarea id="tiny-nectar-ia" x-model="form.cantidad_nectar_ia" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white min-h-[90px]" placeholder="Información adicional"></textarea>
                    </div>
                </div>

                <div class="space-y-2 pt-4 border-t border-slate-200/60">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">v. Cantidad de polen</label>
                    <textarea id="tiny-polen" x-model="form.cantidad_polen" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white min-h-[110px]" placeholder="Cantidad de polen"></textarea>
                </div>
            </div>

            <div class="p-6 bg-slate-50/70 rounded-2xl border border-slate-200 space-y-6">
                <h4 class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">h) Fructificación</h4>

                <div class="space-y-3">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">
                        i. Época de fructificación
                    </label>

                    <div class="overflow-x-auto w-fit shadow-sm rounded-lg border border-slate-300">
                        <table class="border-collapse bg-white text-xs select-none">
                            <thead>
                                <tr class="bg-slate-100 text-slate-700">
                                    <th class="border border-slate-300 w-14 h-8"></th>
                                    <template x-for="m in meses" :key="'h-fruto-'+m">
                                        <th class="border border-slate-300 px-2.5 py-1 text-center font-bold text-[11px] w-9" x-text="m"></th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="border border-slate-300 px-2.5 py-1.5 font-bold text-center bg-slate-50 text-slate-700">
                                        Fruto
                                    </td>
                                    <template x-for="m in meses" :key="'td-fruto-'+m">
                                        <td @click="toggleMes(form.fructificacion_meses, m)"
                                            class="border border-slate-300 h-8 text-center font-black text-sm cursor-pointer hover:bg-slate-100 transition-colors"
                                            :class="form.fructificacion_meses && form.fructificacion_meses.includes(m) ? 'bg-indigo-50 text-indigo-700' : 'text-transparent'">
                                            <span x-text="(form.fructificacion_meses && form.fructificacion_meses.includes(m)) ? 'X' : '-'" :class="(form.fructificacion_meses && form.fructificacion_meses.includes(m)) ? 'opacity-100' : 'opacity-0'"></span>
                                        </td>
                                    </template>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="space-y-1 pt-1">
                        <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                        <textarea id="tiny-fructificacion-ia" x-model="form.fructificacion_ia" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white min-h-[70px]" placeholder="Época de fructificación"></textarea>
                    </div>
                </div>

                <div>
                    @include('components.input-rangos', [
                        'label' => 'ii. Número de frutos',
                        'modelMin' => 'form.frutos_min',
                        'modelMax' => 'form.frutos_max',
                        'modelPromedio' => 'form.frutos_promedio'
                    ])
                </div>

                <div class="space-y-3 pt-2">
                    <div class="flex items-center gap-4">
                        <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">iii. Características del fruto</label>
                        <select x-model="form.fruto_caracteristicas"
                                class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-medium focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">Seleccionar característica del fruto...</option>
                            <template x-for="item in caracFrutoOptions" :key="item.v">
                                <option :value="item.v" x-text="item.t" :selected="form.fruto_caracteristicas == item.v"></option>
                            </template>
                        </select>
                    </div>

                    <div class="space-y-1 pt-1">
                        <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                        <textarea id="tiny-fruto-ia" x-model="form.frutos_ia"
                            class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white min-h-[90px]"
                            placeholder="Información adicional"></textarea>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-slate-50/70 rounded-2xl border border-slate-200 space-y-4">
                <div class="space-y-2">
                    <div>
                        <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">i) Número de eventos reproductivos</label>
                        <select x-model="form.estrategia_reproductiva_planta"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">Selecciona número de eventos...</option>
                            <option value="Iteróparo">Iteróparo</option>
                            <option value="Semélparo">Semélparo</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1 pt-1">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                    <textarea id="tiny-eventos-ia" x-model="form.estrategia_reproductiva_planta_ia"
                            class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white min-h-[90px]"
                            placeholder="Información adicional"></textarea>
                </div>
            </div>

            <div class="p-6 bg-slate-50/70 rounded-2xl border border-slate-200 space-y-6">
                <h4 class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">j) Semillas</h4>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-lg">
                        <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-slate-200">
                            <span class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Latencia</span>
                            <div class="flex items-center gap-3 text-xs font-bold">
                                <label class="flex items-center gap-1.5 cursor-pointer"><input type="radio" x-model="form.semillas_latencia" value="si" class="text-indigo-600"> Sí</label>
                                <label class="flex items-center gap-1.5 cursor-pointer"><input type="radio" x-model="form.semillas_latencia" value="no" class="text-indigo-600"> No</label>
                            </div>
                        </div>
                        <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-slate-200">
                            <span class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Toxicidad</span>
                            <div class="flex items-center gap-3 text-xs font-bold">
                                <label class="flex items-center gap-1.5 cursor-pointer"><input type="radio" x-model="form.semillas_toxicidad" value="si" class="text-indigo-600"> Sí</label>
                                <label class="flex items-center gap-1.5 cursor-pointer"><input type="radio" x-model="form.semillas_toxicidad" value="no" class="text-indigo-600"> No</label>
                            </div>
                        </div>
                    </div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                    <textarea id="tiny-semillas-ia" x-model="form.semillas_caracteristicas_ia" placeholder="Información adicional" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white"></textarea>
                </div>

                <div>
                    @include('components.input-rangos', [
                        'label' => 'ii. Número de semillas por fruto',
                        'modelMin' => 'form.semillas_num_min',
                        'modelMax' => 'form.semillas_num_max',
                        'modelPromedio' => 'form.semillas_num_promedio'
                    ])
                </div>

                <div>
                    @include('components.input-rangos', [
                        'label' => 'iii. Tamaño de las semillas',
                        'modelMin' => 'form.semillas_tam_min',
                        'modelMax' => 'form.semillas_tam_max',
                        'modelPromedio' => 'form.semillas_tam_promedio'
                    ])
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mt-2">Información adicional</label>
                    <textarea id="tiny-semillas-tam-ia" x-model="form.semillas_tam_ia" placeholder="Información adicional sobre tamaño de semillas" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white mt-1"></textarea>
                </div>

                <div>
                    @include('components.input-rangos', [
                        'label' => 'iv. Porcentaje de germinación',
                        'modelMin' => 'form.germinacion_min',
                        'modelMax' => 'form.germinacion_max',
                        'modelPromedio' => 'form.germinacion_promedio'
                    ])
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mt-2">Información adicional</label>
                    <textarea id="tiny-germinacion-ia" x-model="form.germinacion_ia" placeholder="Información adicional sobre germinación" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white mt-1"></textarea>
                </div>

                <div>
                    @include('components.input-rangos', [
                        'label' => 'v. Porcentaje de supervivencia de plántulas',
                        'modelMin' => 'form.supervivencia_min',
                        'modelMax' => 'form.supervivencia_max',
                        'modelPromedio' => 'form.supervivencia_promedio'
                    ])
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mt-2">Información adicional</label>
                    <textarea id="tiny-supervivencia-ia" x-model="form.supervivencia_ia" placeholder="Información adicional sobre supervivencia" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white mt-1"></textarea>
                </div>
            </div>
        </div>

        <div x-show="form.Reino === 'Animalia'" class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200/80 space-y-10">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="text-[22px] font-bold text-slate-700 tracking-tight flex items-center">6. Reproducción animal</h3>
            </div>

            <div class="space-y-2">
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">a) Generalidades</label>
                <textarea id="tiny-repro-animal-gen" x-model="form.descripcion_reproduccion" class="w-full rounded-2xl border border-slate-200 p-4 text-sm bg-slate-50/50 min-h-[80px]" placeholder="Información adicional sobre generalidades"></textarea>
            </div>

            <div class="p-6 bg-slate-50/70 rounded-2xl border border-slate-200 space-y-6">
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">b) Sistema de reproducción animal</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl border bg-white cursor-pointer shadow-sm text-sm font-bold"
                            :class="form.repro_sexual ? 'border-indigo-600 text-indigo-700' : 'border-slate-200 text-slate-600'">
                            <input type="checkbox" x-model="form.repro_sexual" class="rounded text-indigo-600 w-4 h-4">
                            <span>Sexual</span>
                        </label>
                        <label class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl border bg-white cursor-pointer shadow-sm text-sm font-bold"
                            :class="form.repro_asexual ? 'border-indigo-600 text-indigo-700' : 'border-slate-200 text-slate-600'">
                            <input type="checkbox" x-model="form.repro_asexual" class="rounded text-indigo-600 w-4 h-4">
                            <span>Asexual</span>
                        </label>
                    </div>
                </div>

                <div x-show="form.repro_sexual" class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <label class="text-[16px] font-bold text-slate-800 tracking-tight flex items-center">
                            f) Tipo de fecundación:
                        </label>
                        <select x-model="form.tipo_fecundacion_animal"
                            class="w-full sm:w-72 px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-700 outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/5 transition-all cursor-pointer">
                            <option value="">Seleccione...</option>
                            <option value="Interna">Interna</option>
                            <option value="Externa">Externa</option>
                        </select>
                    </div>
                </div>

                <div x-show="form.repro_asexual" class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <label class="text-[16px] font-bold text-slate-800 tracking-tight flex items-center">
                            ii. Tipo de reproducción asexual:
                        </label>
                        <select x-model="form.tipo_reproduccion_asexual_animal"
                            class="w-full sm:w-72 px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-700 outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/5 transition-all cursor-pointer">
                            <option value="">Seleccione...</option>
                            <option value="Bipartición">Bipartición</option>
                            <option value="Fragmentación">Fragmentación</option>
                            <option value="Gemación">Gemación</option>
                            <option value="Poliembrionía">Poliembrionía</option>
                            <option value="Partenogénesis">Partenogénesis</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                    <textarea id="tiny-sistema-repro-animal-ia" x-model="form.sistema_repro_animal_ia" placeholder="Información adicional" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white"></textarea>
                </div>
            </div>

            <div class="p-6 bg-slate-50/70 rounded-2xl border border-slate-200 space-y-4">
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">c) Dimorfismo sexual</label>
                <div class="flex items-center gap-6 bg-white p-3 rounded-xl border border-slate-200 w-fit">
                    <span class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">i. ¿Hay dimorfismo sexual?</span>
                    <div class="flex items-center gap-3 text-xs font-bold">
                        <label class="flex items-center gap-1 cursor-pointer"><input type="radio" x-model="form.hay_dimorfismo" value="si" class="text-indigo-600"> Sí</label>
                        <label class="flex items-center gap-1 cursor-pointer"><input type="radio" x-model="form.hay_dimorfismo" value="no" class="text-indigo-600"> No</label>
                    </div>
                </div>

                <div x-show="form.hay_dimorfismo === 'si'" class="space-y-2 pt-2">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">ii. Tipo de dimorfismo</label>
                    @include('components.multi-select', [
                        'model' => 'form.tipo_dimorfismo',
                        'options' => 'tipoDimorfismoOptions',
                        'placeholder' => 'Selecciona tipo(s) de dimorfismo...'
                    ])
                </div>

                <div class="pt-2">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                    <textarea id="tiny-dimorfismo-ia" x-model="form.dimorfismo_ia" placeholder="Información adicional" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white"></textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">d) Sistemas de apareamiento</label>
                    @include('components.multi-select', [
                        'model' => 'form.sistemas_apareamiento',
                        'options' => 'sistApareamientoOpts',
                        'placeholder' => 'Selecciona sistemas...'
                    ])
                </div>
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">e) Estrategia reproductiva</label>
                    <select x-model="form.estrategia_reproductiva_animal"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                        <option value="">Seleccionar estrategia...</option>
                        <option value="Iteróparos">Iteróparos</option>
                        <option value="Semélparos">Semélparos</option>
                    </select>
                </div>
            </div>

            <div>
                @include('components.input-rangos', [
                    'label' => 'f) Tiempo entre eventos reproductivos',
                    'modelMin' => 'form.tiempo_eventos_min',
                    'modelMax' => 'form.tiempo_eventos_max',
                    'showPromedio' => false,
                    'modelUnidad' => 'form.tiempo_eventos_unidad',
                    'optionsUnidad' => [
                        'dias' => 'Días',
                        'meses' => 'Meses',
                        'anos' => 'Años'
                    ]
                ])
                <label style="margin-top: 20px" class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">Información adicional</label>
                <textarea id="tiny-tiempo-eventos-ia" x-model="form.tiempo_eventos_ia" placeholder="Información adicional de tiempo entre eventos reproductivos" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-slate-50/50 mt-2"></textarea>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-1">g) Edad o talla a la primera reproducción</label>
                    <textarea id="tiny-edad-primera-reproduccion" x-model="form.edad_primera_reproduccion" placeholder="Edad o talla a la primera reproducción" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-slate-50/50 min-h-[80px]"></textarea>
                </div>
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-1">h) Duración de la vida reproductiva</label>
                    <textarea id="tiny-duracion-vida-reproductiva" x-model="form.duracion_vida_reproductiva" placeholder="Duración de la vida reproductiva" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-slate-50/50 min-h-[80px]"></textarea>
                </div>
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-1">i) Época del año y frecuencia del apareamiento</label>
                    <textarea id="tiny-epoca-apareamiento" x-model="form.epoca_frecuencia_apareamiento" placeholder="Época del año y frecuencia del apareamiento..." class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-slate-50/50 min-h-[80px]"></textarea>
                </div>
            </div>

            <div class="p-6 bg-slate-50/70 rounded-2xl border border-slate-200 space-y-4">
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">j) Sitios de anidación o de crianza</label>
                    @include('components.multi-select', [
                        'model' => 'form.sitios_anidacion',
                        'options' => 'sitioAnidacionOpts',
                        'placeholder' => 'Selecciona sitios de anidación...'
                    ])
                </div>
                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">k) Tipo de estructura de anidación o crianza</label>
                    <select x-model="form.tipo_estructura_anidacion" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                        <option value="">Selecciona estructura...</option>
                        <option value="Hueco">Hueco</option>
                        <option value="Madriguera">Madriguera</option>
                        <option value="Nido">Nido</option>
                        <option value="Panal">Panal</option>
                        <option value="Termitero">Termitero</option>
                    </select>
                </div>

                <div>
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">Información adicional</label>
                    <textarea id="tiny-anidacion-ia" x-model="form.anidacion_ia" placeholder="Información adicional de estructura y sitios de anidación" class="w-full rounded-xl border border-slate-200 p-3 text-sm bg-white"></textarea>
                </div>
            </div>

            <div>
                @include('components.input-rangos', [
                    'label' => 'l) Número de huevos o crías',
                    'modelMin' => 'form.crias_min',
                    'modelMax' => 'form.crias_max',
                    'modelPromedio' => 'form.crias_promedio'
                ])
            </div>

            <div class="p-6 bg-slate-50/70 rounded-2xl border border-slate-200 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">
                        m) Cuidado parental
                    </label>
                    <div class="flex items-center gap-3 text-xs font-bold bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-sm">
                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="radio"
                                x-model="form.cuidado_parental"
                                value="si"
                                class="text-indigo-600 focus:ring-indigo-500">
                            <span>Sí</span>
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="radio"
                                x-model="form.cuidado_parental"
                                value="no"
                                @change="form.cuidado_parental_por = ''; form.cuidado_parental_ia = ''"
                                class="text-indigo-600 focus:ring-indigo-500">
                            <span>No</span>
                        </label>
                    </div>
                </div>

                <div x-show="form.cuidado_parental === 'si'" x-cloak class="space-y-4 pt-2 border-t border-slate-200/60">
                    <div class="space-y-1.5">
                        <label class="text-sm font-bold text-slate-700">Tipo de cuidado parental:</label>
                        <select x-model="form.cuidado_parental_por"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-medium focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            <option value="">Selecciona tipo de cuidado parental...</option>
                            <option value="Aloparental">Aloparental</option>
                            <option value="Bipaternal">Bipaternal</option>
                            <option value="Materno">Materno</option>
                            <option value="Paterno">Paterno</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-sm font-bold text-slate-700">Información adicional:</label>
                        <textarea id="tiny-cuidado-parental-ia"
                                x-model="form.cuidado_parental_ia"
                                placeholder="Información adicional sobre el cuidado parental..."
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm min-h-[90px]"></textarea>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-200/60 space-y-1.5">
                    <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center">
                        n) Tiempo de cuidado parental
                    </label>
                    <textarea id="tiny-tiempo-cuidado-parental"
                            x-model="form.tiempo_cuidado_parental"
                            placeholder="Indicar tiempo y frecuencia del cuidado parental..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm min-h-[75px]"></textarea>
                </div>
            </div>

        </div>

        <div x-show="form.Reino === 'Plantae'" class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200/80 space-y-6">
            <h3 class="text-[22px] font-bold text-slate-700 tracking-tight flex items-center">
                6. Dispersión
            </h3>

            <div>
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">a) Tipo de dispersión</label>
                @include('components.multi-select', [
                    'model' => 'form.dispersion_tipo',
                    'options' => 'tipoDispersionOptions',
                    'placeholder' => 'Selecciona tipo de dispersión...'
                ])
            </div>
            <div>
                <label class="text-[16px] font-bold text-slate-700 tracking-tight flex items-center mb-2">b) Estructura o individuo dispersado</label>
                @include('components.multi-select', [
                    'model' => 'form.dispersion_estructura',
                    'options' => 'estructuraDispersionOptions',
                    'placeholder' => 'Selecciona estructura...'
                ])
            </div>

            <div>
                @include('components.input-rangos', [
                    'label' => 'c) Distancia de dispersión',
                    'modelMin' => 'form.dispersion_dist_min',
                    'modelMax' => 'form.dispersion_dist_max',
                    'modelPromedio' => 'form.dispersion_dist_promedio',
                    'modelUnidad' => 'form.dispersion_unidad',
                    'optionsUnidad' => [
                        'm' => 'Metros (m)',
                        'km' => 'Kilómetros (km)',
                        'cm' => 'Centímetros (cm)'
                    ]
                ])
            </div>
        </div>

        <div class="mt-16 flex justify-end pb-24"></div>
    </div>
</div>

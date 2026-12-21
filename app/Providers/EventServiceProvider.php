<?php

namespace App\Providers;

use App\Models\Submenu;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Registered;
use JeroenNoten\LaravelAdminLte\Events\BuildingMenu;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        Event::listen(BuildingMenu::class, function (BuildingMenu $event) {
            $modulos = session('modulos');
            if ($modulos != null) {
                $icon = "";
                $controlador = "";
                $titulo = "";
                foreach ($modulos as $modulo) {
                    switch ($modulo->nombre) {
                        case ("DIRECTORIO"):
                            $icon = 'fa-truck-moving';
                            $controlador = "mdmie";
                            $titulo = "DIRECTORIO";
                            break;
                        case ("MEMBRESIA"):
                            $icon = "fa-chart-pie";
                            $controlador = "mdmie";
                            $titulo = "MEMBRESIA";
                            break;
                        case ("FAMILIAS"):
                            $icon = "fa-truck-loading";
                            $controlador = "mdfam";
                            $titulo = "FAMILIAS";
                            break;
                        case ("LIDERES"):
                            $icon = "fa-truck-loading";
                            $controlador = "mdlid";
                            $titulo = "LIDERES";
                            break;
                        case ("GRUPOS FAMILIARES"):
                            $icon = "fa-users";
                            $controlador = "mggrp";
                            $titulo = "GRUPOS FAMILIARES";
                            break;
                        case ("DEPARTAMENTOS"):
                            $icon = "fa-building";
                            $controlador = "madep";
                            $titulo = "DEPARTAMENTOS";
                            break;
                        case ("ACTIVOS FIJOS"):
                            $icon = "fa-users";
                            $controlador = "Mafactf";
                            $titulo = "ACTIVOS FIJOS";
                            break;
                        case ("REPORTES"):
                            $icon = "fa-plane";
                            $controlador = "madep";
                            $titulo = "REPORTES";
                            break;
                        case ("TESORERIA"):
                            $icon = "fa-map-marker-alt";
                            $controlador = "madep";
                            $titulo = "TESORERIA";
                            break;
                        case ("ADMINISTRACION"):
                            $icon = "fa-people-carry";
                            $controlador = "user";
                            $titulo = "ADMINISTRACION";
                            break;
                        case ("Usuarios"):
                            $icon = "fa-users";
                            $controlador = "usuario";
                            $titulo = "Usuarios";
                            break;
                        case ("Roles"):
                            $icon = "fa-briefcase";
                            $controlador = "roles";
                            $titulo = "Roles";
                            break;

                    }
                    if (
                        $modulo->id_modulo == 5 ||
                        $modulo->id_modulo == 6 ||
                        $modulo->id_modulo == 7||
                        $modulo->id_modulo == 10 ||
                        $modulo->id_modulo == 11 ||
                        $modulo->id_modulo == 12 ||
                        $modulo->id_modulo == 8

                    ) {
                        if ($modulo->id_modulo==10 ||
                        $modulo->id_modulo == 5 ||
                        $modulo->id_modulo == 7 ||
                        $modulo->id_modulo == 11 ||
                        $modulo->id_modulo == 8 ||
                        $modulo->id_modulo == 12 ||
                        $modulo->id_modulo == 6) {

                            $submenus = Submenu::where('id_modulo', $modulo->id_modulo)->get();
                            // Transformar la colección de Eloquent en un array
                            $result = $submenus->map(function ($submenu) {
                                return [
                                    'text' => $submenu->nombre,
                                    'url'  =>  route($submenu->url),
                                    'icon' => 'fas ' .$submenu->icono,
                                    // ... otras propiedades del submenú
                                ];
                            })->toArray();
                            //dd($result);
                            $menuElement['submenu'] = $result;
                            $menuElement['text'] = $modulo->nombre;
                            $menuElement['url'] = $controlador; // Puedes asignar aquí la URL adecuada
                            $menuElement['icon'] = 'fas ' . $icon;

                            $event->menu->add($menuElement);
                        }else{

                            $menuElement2['text'] = $modulo->nombre;
                            $menuElement2['url'] = $controlador; // Puedes asignar aquí la URL adecuada
                            $menuElement2['icon'] = 'fas ' . $icon;

                            $event->menu->add($menuElement2);
                        }

                    }
                }
            }
        });

    }
}

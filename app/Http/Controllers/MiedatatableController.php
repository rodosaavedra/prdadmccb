<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mdmie;


class MiedatatableController extends Controller
{
    public function miembros()
    {
        // $mdmies = Mdmie::where('mdmies.mdMieClas', $id)->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
        //     ->select(
        //         'mdmies.mdMieCmie',
        //         'mdmies.mdMieNmie',
        //         'mdmies.id'
        //     )
        //     ->get();

        $mbros = Mdmie::all();

        return datatables()->of($mbros)->toJson();
    }

    public function miembros_ajax(Request $request, $id)
    {
        // $lid = $request->id;
        $mdmies = Mdmie::where('mdmies.mdMieClas', $id)->join('macats', 'mdmies.mdMieClas', '=', 'macats.maCatClas')
            ->select(
                'mdmies.mdMieCmie',
                'mdmies.mdMieNmie',
                'mdmies.id'
            )
            ->get();

        /*         foreach ($mdmies as $mdmie) {

                    if (count($mdmies) == 0) {

                        echo '{"data": []}';

                        return;
                    }
                    $datosJson = '{
                "data": [';

                    for ($i = 0; $i < count($mdmies); $i++) {

                        $imagen = "<img src='" . $mdmie->mdMieCmie . "' width='40px'>";
                        $imagen = $mdmie->id;
                        $botones =  "<div class='btn-group'><button class='btn btn-primary agregarProducto recuperarBoton' idProducto='" . $mdmie->id . "' codigo='" . $mdmie->mdMieCmie . "'><i class='fa fa-cart-plus'></i></button></div>";

                        $datosJson .= '[
                        "' . ($i + 1) . '",
                        "' . $imagen . '",
                        "' . $mdmie->mdMieCmie . '",
                        "' . $mdmie->mdMieNmie . '",
                        "' . $botones . '"
                    ],';
                    }

                    $datosJson = substr($datosJson, 0, -1);

                    $datosJson .=   ']

            }';
                } */
                // echo $datosJson;
        return datatables()->of($mdmies)->toJson();
    }
}

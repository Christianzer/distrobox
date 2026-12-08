<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CaissesController extends Controller
{
    public function index()
    {
        if (auth()->user()->groupe == 'SA'){
            $entrepots = DB::table('entrepot')
                ->orderBy('nom','asc')
                ->get();
        }else{
           $ids = json_decode(auth()->user()->entrepot_id, true); // décode ["1", "2"]

            $entrepots = DB::table('entrepot')
                ->when(is_array($ids), function ($query) use ($ids) {
                    return $query->whereIn('id_entrepot', $ids);
                }, function ($query) {
                    return $query->whereNull('id_entrepot'); // ou une clause par défaut
                })
                ->get();
        }
        return view('caisses.index', compact('entrepots'));
    }

    public function consulter(Request $request){
        $entrepots = explode(';',$request->entrepotId);
        $entrepotID = $entrepots[0];
        $entrepotName  = $entrepots[1];
        $comptes =  DB::table('users')
            ->whereNotIn('groupe',['SP','GE'])
            ->whereJsonContains('entrepot_id',$entrepotID)
            ->get();

        $transactions = DB::table('paiement')
            ->join('users','users.id','=','paiement.id_agent')
            ->whereJsonContains('users.entrepot_id',$entrepotID)
            ->get();

        return view('caisses.ajax',compact('entrepotName','entrepotID','comptes','transactions','entrepotID'));

    }
    public function enregistrer(Request $request){


        /*
        $montantAgent = DB::table('users')
            ->where('id','=',$request->input('id_proprietaires'))
            ->first();

        if (isset($montantAgent)){
            if ($montantAgent->groupe == 'SC'){

                $montantTotal = DB::table('paiement')
                    ->where('id_agent','=',$request->input('id_proprietaires'))
                    ->where('type_mouvement','=','sor')
                    ->sum('montant');

                $montantReel = $montantTotal + (int)$request->input('montant');

                $montantDepenses = (int)$montantAgent->depense;

                if ($montantReel > $montantDepenses){
                    return redirect()->route('caisses.index')->with('error', 'Le total montant dépasse les dépenses enregistrées pour cet agent.')
                        ->with('entrepotID', $request->input('entrepotID'));
                }
            }
        }

        */






        DB::table('paiement')->insert([
            'date_paiement' => $request->input('date_facture'),
            'type_mouvement' => $request->input('typeTransaction'),
            'id_agent' => $request->input('id_proprietaires'),
            'montant' => $request->input('montant'),
            'description' => $request->input('observation'),
            'entrepot_id' => $request->input('entrepotID')
        ]);

        return redirect()->route('caisses.index')->with('message', 'Transaction enregistrée avec succès.')
            ->with('entrepotID', $request->input('entrepotID'));

    }
    /**
     * Reçu PDF d'une opération de caisse (versement, entrée ou sortie).
     */
    public function recu($id){
        $paiement = DB::table('paiement')
            ->leftJoin('users', 'users.id', '=', 'paiement.id_agent')
            ->leftJoin('entrepot', 'entrepot.id_entrepot', '=', 'paiement.entrepot_id')
            ->where('paiement.id_paiement', $id)
            ->select('paiement.*', 'users.personnel', 'users.groupe', 'users.telephone', 'entrepot.nom as entrepot')
            ->first();

        if (!$paiement) {
            abort(404, 'Opération de caisse introuvable.');
        }

        // Un utilisateur non Super Admin ne voit que les reçus de ses entrepôts
        if (auth()->user()->groupe != 'SA') {
            $ids = json_decode(auth()->user()->entrepot_id ?? '[]', true);
            if (!is_array($ids) || !in_array((string) $paiement->entrepot_id, array_map('strval', $ids), true)) {
                abort(403);
            }
        }

        $numero = 'CA' . str_pad($paiement->id_paiement, 7, '0', STR_PAD_LEFT);
        $logo = 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('front/logoEmaster.png')));

        $pdf = Pdf::loadView('impression.recu_caisse', compact('paiement', 'numero', 'logo'))
            ->setPaper('a5', 'landscape')
            ->setOption('isFontSubsettingEnabled', true); // n'embarque que les caractères utilisés (reçu léger)

        return $pdf->stream('recu_' . $numero . '.pdf');
    }

    public function supprimer(Request $request){
        DB::table('paiement')
            ->where('id_paiement', $request->input('code_transaction'))
            ->delete();

        return redirect()->route('caisses.index')->with('success', 'Transaction annulée avec succès.')->with('entrepotID', $request->input('entrepotID'));
    }
}

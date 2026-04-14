<?php

namespace App\Http\Controllers;

use App\Services\MedicineService;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    private MedicineService $medicineService;

    public function __construct(MedicineService $medicineService)
    {
        $this->medicineService = $medicineService;
    }

    /**
     * Get list of medicines (for AJAX)
     */
    public function index()
    {
        $medicines = $this->medicineService->getMedicines();
        return response()->json(['data' => $medicines]);
    }

    /**
     * Get prices for a specific medicine
     */
    public function prices($medicineId)
    {
        $prices = $this->medicineService->getMedicinePrices($medicineId);
        return response()->json(['data' => $prices]);
    }

    /**
     * Get current price for a medicine
     */
    public function currentPrice($medicineId)
    {
        $price = $this->medicineService->getCurrentPrice($medicineId);
        return response()->json([
            'medicine_id' => $medicineId,
            'current_price' => $price,
        ]);
    }
}

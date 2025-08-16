use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerApiController;
use App\Http\Controllers\Api\ServiceApiController;
use App\Http\Controllers\Api\AppointmentApiController;
Route::apiResource('customers' , CustomerApiController::class);
Route::apiResource('services' , ServiceApiController::class);
Route::apiResource('appointments' , AppointmentApiController::class);

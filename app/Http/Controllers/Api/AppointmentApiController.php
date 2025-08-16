namespace App\Http\Controllers\Api;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class AppointmentApiController extends Controller
{
public function index()
{
return Appointment::with(['customer', 'service'])->get();
}
{
public function store(Request $request)
$appointment = Appointment::create($request->all());
return response()->json($appointment->load('customer' , 'service'), 201);
}
public function show(Appointment $appointment)
return $appointment->load('customer', 'service');
{
}
{
public function update(Request $request, Appointment $appointment)
$appointment->update($request->all());
return response()->json($appointment->load('customer', 'service'), 200);
}
{
public function destroy(Appointment $appointment)
$appointment->delete();
return response()->json(null, 204);
}
}
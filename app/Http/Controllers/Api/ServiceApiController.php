namespace App\Http\Controllers\Api;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class ServiceApiController extends Controller
{
public function index()
{
return Service::all();
}
{
public function store(Request $request)
$service = Service::create($request->all());
return response()->json($service, 201);
}
}
public function show(Service $s)
return $s;
{
}
{
public function update(Request $request, Service $s)
$s->update($request->all());
return response()->json($s, 200);
}
{
public function destroy(Service $s)
$s->delete();
return response()->json(null, 204);
}
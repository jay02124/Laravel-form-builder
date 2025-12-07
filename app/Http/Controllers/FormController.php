<?php
namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormController extends Controller
{
    public function index()
    {
        $forms = Form::all();
        return view('forms.index', compact('forms'));
    }

    public function create()
    {
        return view('forms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'structure' => 'required|json',
        ]);

        Form::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'structure' => $request->structure,
        ]);

        return redirect()->route('forms.index')->with('success', 'Form created successfully.');
    }

    public function show($slug)
    {
        $form = Form::where('slug', $slug)->firstOrFail();
        // dd($form);
        return view('forms.show', compact('form'));
    }

    public function submit(Request $request, $slug)
    {
        $form = Form::where('slug', $slug)->firstOrFail();
        $request->validate($this->getValidationRules($form->structure));

        FormSubmission::create([
            'form_id' => $form->id,
            'data' => $request->except('_token'),
        ]);

        return redirect()->back()->with('success', 'Form submitted successfully.');
    }

    private function getValidationRules($structure)
    {
        $rules = [];
        foreach ($structure['containers'] ?? [] as $container) {
            foreach ($container['fields'] ?? [] as $field) {
                if ($field['isRequired']) {
                    $rules[$field['name']] = 'required';
                }
            }
        }
        return $rules;
    }
}
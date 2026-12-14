<?php

namespace App\Http\Controllers;

use App\Models\Test;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TestController extends Controller
{
    /**
     * Fields maintained in activity history.
     */
    private function auditFields(): array
    {
        return [
            'test_code',
            'name',
            'category',
            'description',
            'default_price',
            'processing_time',
            'instructions',
            'is_active',
        ];
    }

    /**
     * Clean and prepare parameter rows.
     */
    private function prepareParameters(array $parameters): array
    {
        return collect($parameters)
            ->filter(function ($row) {
                return collect($row)->contains(
                    fn ($value) => trim((string) $value) !== ''
                );
            })
            ->map(function ($row) {
                return [
                    'parameter' => trim($row['parameter'] ?? ''),
                    'unit' => trim($row['unit'] ?? ''),
                    'nr_male' => trim($row['nr_male'] ?? ''),
                    'nr_female' => trim($row['nr_female'] ?? ''),
                ];
            })
            ->filter(fn ($row) => $row['parameter'] !== '')
            ->values()
            ->all();
    }

    /**
     * Clean and prepare sub-tests with their parameter rows.
     * A sub-test is kept only when it has a name and at least
     * one named parameter, mirroring prepareParameters().
     */
    private function prepareSubTests(array $subTests): array
    {
        $prepared = [];

        foreach ($subTests as $subTest) {

            if (!is_array($subTest)) {
                continue;
            }

            $name = trim($subTest['name'] ?? '');

            if ($name === '') {
                continue;
            }

            $parameters = $this->prepareParameters(
                $subTest['parameters'] ?? []
            );

            if (empty($parameters)) {
                continue;
            }

            $prepared[] = [
                'name' => $name,
                'sort_order' => count($prepared),
                'parameters' => $parameters,
            ];
        }

        return $prepared;
    }

    /**
     * Display all laboratory tests with their parameters.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $tests = Test::with(['parameters', 'subTests.parameters'])
            ->when($search, function ($query, $search) {

                $query->where(function ($q) use ($search) {

                    $q->where('test_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")

                        ->orWhereHas('parameters', function ($parameterQuery) use ($search) {
                            $parameterQuery->where(
                                'parameter',
                                'like',
                                "%{$search}%"
                            );
                        })

                        ->orWhereHas('subTests', function ($subTestQuery) use ($search) {
                            $subTestQuery->where(
                                'name',
                                'like',
                                "%{$search}%"
                            );
                        })

                        ->orWhereHas('subTests.parameters', function ($parameterQuery) use ($search) {
                            $parameterQuery->where(
                                'parameter',
                                'like',
                                "%{$search}%"
                            );
                        });
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('tests.index', compact(
            'tests',
            'search',
            'perPage'
        ));
    }

    /**
     * Store a new laboratory test.
     */
    public function store(Request $request)
    {
        $data = $request->validate([

            'test_code' => [
                'required',
                'string',
                'max:50',
                'unique:tests,test_code',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'default_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'processing_time' => [
                'nullable',
                'string',
                'max:100',
            ],

            'instructions' => [
                'nullable',
                'string',
            ],

            'parameters' => [
                'nullable',
                'array',
            ],

            'parameters.*.parameter' => [
                'nullable',
                'string',
                'max:255',
            ],

            'parameters.*.unit' => [
                'nullable',
                'string',
                'max:100',
            ],

            'parameters.*.nr_male' => [
                'nullable',
                'string',
                'max:100',
            ],

            'parameters.*.nr_female' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sub_tests' => [
                'nullable',
                'array',
            ],

            'sub_tests.*.name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sub_tests.*.parameters' => [
                'nullable',
                'array',
            ],

            'sub_tests.*.parameters.*.parameter' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sub_tests.*.parameters.*.unit' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sub_tests.*.parameters.*.nr_male' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sub_tests.*.parameters.*.nr_female' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $parameters = $this->prepareParameters(
            $request->input('parameters', [])
        );

        $subTests = $this->prepareSubTests(
            $request->input('sub_tests', [])
        );

        DB::transaction(function () use ($data, $parameters, $subTests) {

            $testData = collect($data)
                ->except(['parameters', 'sub_tests'])
                ->all();

            $test = Test::create($testData);

            if (!empty($parameters)) {
                $test->parameters()->createMany($parameters);
            }

            foreach ($subTests as $subTest) {

                $parameters = $subTest['parameters'];

                $createdSubTest = $test->subTests()->create([
                    'name' => $subTest['name'],
                    'sort_order' => $subTest['sort_order'],
                ]);

                $createdSubTest->parameters()->createMany($parameters);
            }

            ActivityLogger::log(
                action: 'created',
                module: 'Test Management',
                description: 'New laboratory test added: ' . $test->name,
                newValues: $test->only($this->auditFields())
            );
        });

        return redirect()
            ->route('tests.index')
            ->with('success', 'Laboratory test added successfully.');
    }

    /**
     * Display the edit form with saved parameters.
     */
    public function edit($id)
    {
        $test = Test::with(['parameters', 'subTests.parameters'])
            ->findOrFail($id);

        return view('tests.edit', compact('test'));
    }

    /**
     * Update an existing laboratory test and its parameters.
     */
    public function update(Request $request, $id)
    {
        $test = Test::with('parameters')
            ->findOrFail($id);

        $data = $request->validate([

            'test_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tests', 'test_code')->ignore($test->id),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'default_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'processing_time' => [
                'nullable',
                'string',
                'max:100',
            ],

            'instructions' => [
                'nullable',
                'string',
            ],

            'parameters' => [
                'nullable',
                'array',
            ],

            'parameters.*.parameter' => [
                'nullable',
                'string',
                'max:255',
            ],

            'parameters.*.unit' => [
                'nullable',
                'string',
                'max:100',
            ],

            'parameters.*.nr_male' => [
                'nullable',
                'string',
                'max:100',
            ],

            'parameters.*.nr_female' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sub_tests' => [
                'nullable',
                'array',
            ],

            'sub_tests.*.name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sub_tests.*.parameters' => [
                'nullable',
                'array',
            ],

            'sub_tests.*.parameters.*.parameter' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sub_tests.*.parameters.*.unit' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sub_tests.*.parameters.*.nr_male' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sub_tests.*.parameters.*.nr_female' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $parameters = $this->prepareParameters(
            $request->input('parameters', [])
        );

        $subTests = $this->prepareSubTests(
            $request->input('sub_tests', [])
        );

        DB::transaction(function () use (
            $test,
            $data,
            $parameters,
            $subTests,
            $request
        ) {

            $oldValues = $test->only($this->auditFields());

            // Update main test details.
            $testData = collect($data)
                ->except(['parameters', 'sub_tests'])
                ->all();

            $test->update($testData);

            /*
             * Replace parameters only when the edit form
             * explicitly submits the parameters section.
             */
            if ($request->boolean('parameters_submitted')) {

                // Remove previous parameter records.
                $test->parameters()->delete();

                // Save newly submitted parameter records.
                if (!empty($parameters)) {
                    $test->parameters()->createMany($parameters);
                }
            }

            /*
             * Replace sub-tests only when the edit form
             * explicitly submits the sub-tests section.
             * Deleting a sub-test also deletes its parameters
             * through the foreign key cascade.
             */
            if ($request->boolean('sub_tests_submitted')) {

                $test->subTests()->delete();

                foreach ($subTests as $subTest) {

                    $createdSubTest = $test->subTests()->create([
                        'name' => $subTest['name'],
                        'sort_order' => $subTest['sort_order'],
                    ]);

                    $createdSubTest->parameters()->createMany(
                        $subTest['parameters']
                    );
                }
            }

            $test->refresh();

            $newValues = $test->only($this->auditFields());

            ActivityLogger::log(
                action: 'updated',
                module: 'Test Management',
                description: 'Laboratory test updated: ' . $test->name,
                oldValues: $oldValues,
                newValues: $newValues
            );
        });

        return redirect()
            ->route('tests.index')
            ->with('success', 'Laboratory test updated successfully.');
    }

    /**
     * Delete a laboratory test using soft delete.
     */
    public function destroy($id)
    {
        $test = Test::findOrFail($id);

        DB::transaction(function () use ($test) {

            $oldValues = $test->only($this->auditFields());

            $testName = $test->name;

            $test->delete();

            ActivityLogger::log(
                action: 'deleted',
                module: 'Test Management',
                description: 'Laboratory test soft deleted: ' . $testName,
                oldValues: $oldValues
            );
        });

        return redirect()
            ->route('tests.index')
            ->with('success', 'Laboratory test deleted successfully.');
    }
}

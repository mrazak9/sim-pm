<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuQuestion;
use App\Models\MsAnswerType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class QuQuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = QuQuestion::with(['answerType', 'answerType.answerChoice']);

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('question', 'ilike', '%' . $request->search . '%')
                    ->orWhere('kodequestion', 'ilike', '%' . $request->search . '%');
            });
        }

        if ($request->has('kodeat') && $request->kodeat) {
            $query->where('kodeat', $request->kodeat);
        }

        $perPage = $request->get('per_page', 20);
        $data = $query->orderBy('infoleft')->paginate($perPage);

        // Add depth to each item
        $data->getCollection()->transform(function ($item) {
            $item->depth = $item->depth;
            $item->is_leaf = $item->is_leaf;
            return $item;
        });

        return response()->json($data);
    }

    public function tree()
    {
        $questions = QuQuestion::with(['answerType'])
            ->orderBy('infoleft')
            ->get();

        // Build tree structure
        $tree = $this->buildTree($questions);

        return response()->json([
            'success' => true,
            'data' => $tree,
        ]);
    }

    private function buildTree($items, $parentId = null)
    {
        $tree = [];
        foreach ($items as $item) {
            if ($item->parentquestion == $parentId) {
                $children = $this->buildTree($items, $item->noquestion);
                $node = [
                    'noquestion' => $item->noquestion,
                    'kodequestion' => $item->kodequestion,
                    'question' => $item->question,
                    'kodeat' => $item->kodeat,
                    'answer_type' => $item->answerType,
                    'infoleft' => $item->infoleft,
                    'inforight' => $item->inforight,
                    'depth' => $item->depth,
                    'is_leaf' => $item->is_leaf,
                ];
                if (!empty($children)) {
                    $node['children'] = $children;
                }
                $tree[] = $node;
            }
        }
        return $tree;
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodequestion' => 'required|string|max:50',
            'question' => 'required|string',
            'kodeat' => 'nullable|integer|exists:simmutu.mutu.ms_answertype,kodeat',
            'parentquestion' => 'nullable|integer|exists:simmutu.mutu.qu_question,noquestion',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            return DB::connection('simmutu')->transaction(function () use ($request) {
                $parentId = $request->parentquestion;

                if ($parentId) {
                    // Insert as child
                    $parent = QuQuestion::find($parentId);
                    $rightValue = $parent->inforight;

                    // Make space for new node
                    QuQuestion::where('inforight', '>=', $rightValue)
                        ->update(['inforight' => DB::raw('inforight + 2')]);
                    QuQuestion::where('infoleft', '>', $rightValue)
                        ->update(['infoleft' => DB::raw('infoleft + 2')]);

                    $infoleft = $rightValue;
                    $inforight = $rightValue + 1;
                } else {
                    // Insert as root
                    $maxRight = QuQuestion::max('inforight') ?? 0;
                    $infoleft = $maxRight + 1;
                    $inforight = $maxRight + 2;
                }

                $question = QuQuestion::create([
                    'kodequestion' => $request->kodequestion,
                    'question' => $request->question,
                    'kodeat' => $request->kodeat,
                    'parentquestion' => $parentId,
                    'infoleft' => $infoleft,
                    'inforight' => $inforight,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Pertanyaan berhasil ditambahkan',
                    'data' => $question->load('answerType'),
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan pertanyaan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $data = QuQuestion::with(['answerType', 'parent', 'children'])->find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Pertanyaan tidak ditemukan',
            ], 404);
        }

        $data->depth = $data->depth;
        $data->is_leaf = $data->is_leaf;

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = QuQuestion::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Pertanyaan tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kodequestion' => 'required|string|max:50',
            'question' => 'required|string',
            'kodeat' => 'nullable|integer|exists:simmutu.mutu.ms_answertype,kodeat',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data->update([
                'kodequestion' => $request->kodequestion,
                'question' => $request->question,
                'kodeat' => $request->kodeat,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pertanyaan berhasil diupdate',
                'data' => $data->load('answerType'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate pertanyaan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $data = QuQuestion::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Pertanyaan tidak ditemukan',
            ], 404);
        }

        try {
            return DB::connection('simmutu')->transaction(function () use ($data) {
                $left = $data->infoleft;
                $right = $data->inforight;
                $width = $right - $left + 1;

                // Delete node and all descendants
                QuQuestion::where('infoleft', '>=', $left)
                    ->where('inforight', '<=', $right)
                    ->delete();

                // Update remaining nodes
                QuQuestion::where('inforight', '>', $right)
                    ->update(['inforight' => DB::raw("inforight - $width")]);
                QuQuestion::where('infoleft', '>', $right)
                    ->update(['infoleft' => DB::raw("infoleft - $width")]);

                return response()->json([
                    'success' => true,
                    'message' => 'Pertanyaan berhasil dihapus',
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pertanyaan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function moveUp($id)
    {
        return $this->move($id, 'up');
    }

    public function moveDown($id)
    {
        return $this->move($id, 'down');
    }

    private function move($id, $direction)
    {
        $node = QuQuestion::find($id);

        if (!$node) {
            return response()->json([
                'success' => false,
                'message' => 'Pertanyaan tidak ditemukan',
            ], 404);
        }

        try {
            return DB::connection('simmutu')->transaction(function () use ($node, $direction) {
                // Find sibling
                $siblingQuery = QuQuestion::where('parentquestion', $node->parentquestion);

                if ($direction === 'up') {
                    $sibling = $siblingQuery->where('inforight', '<', $node->infoleft)
                        ->orderBy('inforight', 'desc')
                        ->first();
                } else {
                    $sibling = $siblingQuery->where('infoleft', '>', $node->inforight)
                        ->orderBy('infoleft', 'asc')
                        ->first();
                }

                if (!$sibling) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak dapat memindahkan pertanyaan',
                    ], 400);
                }

                // Swap positions using nested set
                $this->swapNodes($node, $sibling);

                return response()->json([
                    'success' => true,
                    'message' => 'Pertanyaan berhasil dipindahkan',
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memindahkan pertanyaan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function swapNodes($node1, $node2)
    {
        // Ensure node1 is before node2
        if ($node1->infoleft > $node2->infoleft) {
            $temp = $node1;
            $node1 = $node2;
            $node2 = $temp;
        }

        $width1 = $node1->inforight - $node1->infoleft + 1;
        $width2 = $node2->inforight - $node2->infoleft + 1;

        // Temporarily move node1 out of the way
        $tempOffset = QuQuestion::max('inforight') + 1;

        // Move node1 to temp position
        QuQuestion::where('infoleft', '>=', $node1->infoleft)
            ->where('inforight', '<=', $node1->inforight)
            ->update([
                'infoleft' => DB::raw("infoleft + $tempOffset"),
                'inforight' => DB::raw("inforight + $tempOffset"),
            ]);

        // Move node2 to node1's position
        $shift = $node1->infoleft - $node2->infoleft;
        QuQuestion::where('infoleft', '>=', $node2->infoleft)
            ->where('inforight', '<=', $node2->inforight)
            ->update([
                'infoleft' => DB::raw("infoleft + $shift"),
                'inforight' => DB::raw("inforight + $shift"),
            ]);

        // Move node1 from temp to node2's original position
        $newPos = $node2->infoleft + $width2 - $width1;
        $finalShift = $newPos - $node1->infoleft;
        QuQuestion::where('infoleft', '>=', $node1->infoleft + $tempOffset)
            ->where('inforight', '<=', $node1->inforight + $tempOffset)
            ->update([
                'infoleft' => DB::raw("infoleft - $tempOffset + $finalShift + $width2"),
                'inforight' => DB::raw("inforight - $tempOffset + $finalShift + $width2"),
            ]);
    }

    public function getAnswerTypes()
    {
        $data = MsAnswerType::with('answerChoice')
            ->orderBy('answertype')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function getParentOptions()
    {
        $data = QuQuestion::select('noquestion', 'kodequestion', 'question', 'infoleft', 'inforight')
            ->orderBy('infoleft')
            ->get()
            ->map(function ($item) {
                $item->depth = $item->depth;
                return $item;
            });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}


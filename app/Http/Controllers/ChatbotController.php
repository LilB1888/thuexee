<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Vehicle;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatbotController extends Controller
{
    public function __construct(
        protected GeminiService $geminiService
    ) {}

    /**
     * Display the full chatbot interface.
     */
    public function index(): View
    {
        $featuredVehicles = Vehicle::where('status', 'available')
            ->take(3)
            ->get();

        $suggestions = [
            'Tìm xe giá dưới 1 triệu/ngày',
            'Báo giá thuê xe 7 chỗ đi gia đình',
            'Thủ tục thuê xe tự lái cần những giấy tờ gì?',
            'Hệ thống có dòng xe điện VinFast không?',
            'Giá thuê xe 4-5 chỗ Sedan theo ngày',
            'Liên hệ hotline đặt xe khẩn cấp',
        ];

        if (auth()->check()) {
            if (auth()->user()->isAdmin()) {
                array_unshift(
                    $suggestions,
                    '📊 Tổng doanh thu hiện tại của hệ thống',
                    '📋 Kiểm tra danh sách đơn thuê chờ duyệt',
                    '🚗 Báo cáo tình trạng đội xe toàn hệ thống'
                );
            } else {
                array_unshift($suggestions, '📑 Kiểm tra lịch sử các đơn thuê của tôi');
            }
        }

        return view('chatbot', compact('featuredVehicles', 'suggestions'));
    }

    /**
     * Handle incoming chat message, generate reply, and save to chat_messages table.
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array'],
            'history.*.role' => ['nullable', 'string', 'in:user,model'],
            'history.*.content' => ['nullable', 'string'],
        ]);

        $userMessage = trim($validated['message']);
        $history = $validated['history'] ?? [];
        $currentUser = auth()->user();
        $userId = $currentUser?->id;
        $sessionId = $request->session()->getId();

        // 1. Lưu tin nhắn người dùng vào bảng chat_messages
        $userChatMessage = ChatMessage::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'sender' => 'user',
            'message' => $userMessage,
        ]);

        // 2. Tạo phản hồi từ GeminiService (kèm context lịch sử và user hiện tại)
        $reply = $this->geminiService->generateReply($userMessage, $history, $currentUser);

        // 3. Lưu phản hồi của bot vào bảng chat_messages
        $botChatMessage = ChatMessage::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'sender' => 'bot',
            'message' => $reply,
        ]);

        return response()->json([
            'status' => 'success',
            'reply' => $reply,
            'user_message_id' => $userChatMessage->id,
            'bot_message_id' => $botChatMessage->id,
        ]);
    }

    /**
     * Lấy lịch sử chat đã lưu trong bảng chat_messages
     */
    public function history(Request $request): JsonResponse
    {
        $userId = auth()->id();
        $sessionId = $request->session()->getId();

        $query = ChatMessage::query();

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where(function ($q) use ($sessionId) {
                $q->whereNull('user_id')
                    ->where('session_id', $sessionId);
            });
        }

        $messages = $query->orderBy('created_at', 'asc')
            ->take(50)
            ->get(['id', 'sender', 'message', 'created_at']);

        return response()->json([
            'status' => 'success',
            'messages' => $messages,
        ]);
    }

    /**
     * Xóa lịch sử chat trong bảng chat_messages
     */
    public function clearHistory(Request $request): JsonResponse
    {
        $userId = auth()->id();
        $sessionId = $request->session()->getId();

        $query = ChatMessage::query();

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->whereNull('user_id')->where('session_id', $sessionId);
        }

        $query->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Lịch sử trò chuyện đã được làm mới.',
        ]);
    }
}

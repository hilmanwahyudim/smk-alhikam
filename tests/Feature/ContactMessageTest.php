<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', 'admin@smk-alhikam.me')->firstOrFail();
    }

    public function test_public_contact_page_renders_form_and_school_contact_info(): void
    {
        $setting = SchoolSetting::current();

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Kotak Pesan &amp; Saran', false)
            ->assertSee('Kirim Pesan atau Saran')
            ->assertSee('action="'.route('contact.store').'"', false)
            ->assertSee($setting->address)
            ->assertSee($setting->effectiveSpmbServiceHours())
            ->assertSee('https://maps.app.goo.gl/1DPRjrr88UPCS9GV9');

        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('contact.create').'"', false);
    }

    public function test_public_contact_submission_validates_required_and_invalid_fields(): void
    {
        $this->from(route('contact.create'))
            ->post('/kontak', [
                'email' => 'bukan-email-valid',
            ])
            ->assertRedirect(route('contact.create'))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_public_contact_submission_stores_unread_message_and_flashes_status(): void
    {
        $response = $this->post('/kontak', [
            'name' => 'Budi Santoso',
            'phone' => '0812-3456-7890',
            'email' => 'budi@example.com',
            'subject' => 'Pertanyaan Program PPLG',
            'message' => 'Assalamualaikum, apakah tersedia kunjungan sekolah sebelum pendaftaran SPMB?',
        ]);

        $response->assertRedirect(route('contact.create'))
            ->assertSessionHas('status');

        $message = ContactMessage::firstOrFail();

        $this->assertSame('Budi Santoso', $message->name);
        $this->assertSame('0812-3456-7890', $message->phone);
        $this->assertSame('budi@example.com', $message->email);
        $this->assertSame('Pertanyaan Program PPLG', $message->subject);
        $this->assertFalse($message->is_read);
        $this->assertNull($message->read_at);

        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('Pesan dan saran Anda telah berhasil dikirim');
    }

    public function test_public_contact_submission_is_throttled(): void
    {
        $payload = [
            'name' => 'Pengirim Uji',
            'subject' => 'Uji Batas Kirim',
            'message' => 'Isi pesan pengujian throttle.',
        ];

        for ($i = 0; $i < 10; $i++) {
            $this->post('/kontak', $payload)
                ->assertRedirect(route('contact.create'));
        }

        $this->post('/kontak', $payload)->assertStatus(429);
        $this->assertDatabaseCount('contact_messages', 10);
    }

    public function test_admin_messages_routes_require_authentication(): void
    {
        $message = ContactMessage::create([
            'name' => 'Tamu',
            'subject' => 'Cek Auth',
            'message' => 'Pesan uji autentikasi.',
        ]);

        $this->get('/admin/messages')->assertRedirect('/admin/login');
        $this->patch('/admin/messages/'.$message->id.'/read')->assertRedirect('/admin/login');
        $this->delete('/admin/messages/'.$message->id)->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_filter_toggle_read_and_delete_messages(): void
    {
        $unread = ContactMessage::create([
            'name' => 'Siti Aminah',
            'phone' => '0813-9876-5432',
            'email' => 'siti@example.com',
            'subject' => 'Saran Jadwal Kunjungan',
            'message' => 'Mohon informasi jadwal kunjungan orang tua calon santri.',
            'is_read' => false,
        ]);

        $read = ContactMessage::create([
            'name' => 'Hendra Wijaya',
            'phone' => null,
            'email' => 'hendra@example.com',
            'subject' => 'Kerja Sama PKL',
            'message' => 'Perusahaan kami siap menerima siswa PKL jurusan PPLG.',
            'is_read' => true,
            'read_at' => now()->subHour(),
        ]);

        // Dashboard shows Kotak Pesan counter and sidebar link
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kotak Pesan')
            ->assertSee('1 belum dibaca')
            ->assertSee(route('admin.messages.index'));

        // All messages listed, with WhatsApp quick reply link for sender with phone
        $this->actingAs($this->admin)
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('Saran Jadwal Kunjungan')
            ->assertSee('Hendra Wijaya')
            ->assertSee('Kerja Sama PKL')
            ->assertSee('https://wa.me/6281398765432', false);

        // Filter unread
        $this->actingAs($this->admin)
            ->get(route('admin.messages.index', ['filter' => 'unread']))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertDontSee('Hendra Wijaya');

        // Filter read
        $this->actingAs($this->admin)
            ->get(route('admin.messages.index', ['filter' => 'read']))
            ->assertOk()
            ->assertSee('Hendra Wijaya')
            ->assertDontSee('Siti Aminah');

        // Toggle unread -> read
        $this->actingAs($this->admin)
            ->from(route('admin.messages.index'))
            ->patch(route('admin.messages.toggle-read', $unread))
            ->assertRedirect(route('admin.messages.index'))
            ->assertSessionHas('status');

        $unread->refresh();
        $this->assertTrue($unread->is_read);
        $this->assertNotNull($unread->read_at);

        // Toggle read -> unread
        $this->actingAs($this->admin)
            ->from(route('admin.messages.index'))
            ->patch(route('admin.messages.toggle-read', $unread))
            ->assertRedirect(route('admin.messages.index'))
            ->assertSessionHas('status');

        $unread->refresh();
        $this->assertFalse($unread->is_read);
        $this->assertNull($unread->read_at);

        // Delete message
        $this->actingAs($this->admin)
            ->from(route('admin.messages.index'))
            ->delete(route('admin.messages.destroy', $read))
            ->assertRedirect(route('admin.messages.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('contact_messages', ['id' => $read->id]);
        $this->assertDatabaseHas('contact_messages', ['id' => $unread->id]);
    }
}

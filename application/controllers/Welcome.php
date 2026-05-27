<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
		header('Access-Control-Allow-Headers: Content-Type');
		$this->load->model('Banner_model');
		$this->load->model('Event_model');
		$this->load->model('Content_model');
	}

	public function index()
	{
		$data['banners'] = $this->Banner_model->get_all_banners();
		$data['events'] = $this->Event_model->get_upcoming_events_with_slots();
		$data['rewind_events'] = $this->Event_model->get_all_events_for_rewind();
		$data['gallery_images'] = $this->Content_model->get_gallery_images(18);
		$data['reels'] = $this->Content_model->get_all_active_videos();
		$data['viewpage'] = 'index';
		$this->load->view('welcome_message', array_merge($this->data, $data));
	}

	public function event_booking()
	{
		$data['banners'] = $this->Banner_model->get_all_banners();
		$data['events'] = $this->Event_model->get_upcoming_events_with_slots();
		$data['viewpage'] = 'event-booking';
		$this->load->view('welcome_message', array_merge($this->data, $data));
	}

	public function about()
	{
		$data['viewpage'] = 'about';
		$this->load->view('welcome_message', array_merge($this->data, $data));
	}

	public function news_and_articles()
	{
		$news_search = $this->input->get('news_q', TRUE);
		$articles_search = $this->input->get('articles_q', TRUE);
		$data['news_items'] = $this->Content_model->get_content_items('news', $news_search);
		$data['news_search_query'] = $news_search;
		$data['articles_items'] = $this->Content_model->get_content_items('article', $articles_search);
		$data['articles_search_query'] = $articles_search;
		$data['pagetitle'] = 'News and Articles';
		$data['viewpage'] = 'news-and-articles';
		$this->load->view('welcome_message', array_merge($this->data, $data));
	}

	public function gallery()
	{
		$data['event_titles'] = $this->Content_model->get_unique_event_titles();
		$data['gallery_images'] = $this->Content_model->get_all_gallery_images();
		$data['pagetitle'] = 'Gallery';
		$data['viewpage'] = 'gallery';
		$this->load->view('welcome_message', array_merge($this->data, $data));
	}

	public function test()
	{
		$data['viewpage'] = 'test';
		$this->load->view('welcome_message', array_merge($this->data, $data));
	}

	public function events()
	{
		$data['rewind_events'] = $this->Event_model->get_all_events_for_rewind();
		$data['viewpage'] = 'events';
		$this->load->view('welcome_message', array_merge($this->data, $data));
	}
	
	public function ots_2026_calendar()
	{
		$this->load->model('Ots_calendar_model');

		$data['calendar'] = $this->Ots_calendar_model->get_ots_2026_calendar();
		$data['viewpage'] = 'ots-2026-calendar';

		$this->load->view('welcome_message', array_merge($this->data, $data));
	}

}

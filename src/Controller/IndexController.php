<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Repository\NewsRepository;
use App\Repository\ReservationRepository;
use App\Repository\TextContentRepository;
use App\Services\ReservationFormatter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use DateTime;


class IndexController extends AbstractController
{
    /**
     * @Route("/", name="index")
     * @param ReservationRepository $reservationRepository
     * @param NewsRepository        $newsRepository
     * @param ReservationFormatter  $reservationFormatter
     * @param TextContentRepository $textContentRepository
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function index(ReservationRepository $reservationRepository, NewsRepository $newsRepository, ReservationFormatter $reservationFormatter, TextContentRepository $textContentRepository)
    {
        $today = new DateTime(date("Y-m-d H:i:s"));
        $reservationsHorizon = new DateTime("+ 2 week"); /* now two weeks, Buchungen der nächsten 2 Wochen werden angezeigt */
        $tournamentsHorizon = new DateTime("+ 16 week"); /*tournaments/leagues: 16 weeks */
        $tourneys = $reservationRepository->findByTypes([Reservation::TYPE_TOURNEY, Reservation::TYPE_LEAGUE_1, Reservation::TYPE_LEAGUE_2, Reservation::TYPE_LEAGUE_3], $today, $tournamentsHorizon);
        $reservations = $reservationRepository->findByTypes([Reservation::TYPE_TABLE, Reservation::TYPE_OTHERS], $today, $reservationsHorizon);
        $reservations = $reservationFormatter->formatByDays($reservations);

        $news = $newsRepository->findOneBy([], ['createdAt' => 'desc']);


        $homeText = $textContentRepository->find(1);


        return $this->render(
            'index/index.html.twig',
            [
                'news'         => $news,
                'reservations' => $reservations,
                'tourneys'     => $tourneys,
                'homeText'     => $homeText,
            ]
        );
    }

    /**
     * @Route("/clubliga", name="clubliga")
     */
    public function clubLiga() {
        return $this->render('club_liga/index.html.twig');
    }
    
    /**
     * @Route("/clubliga1", name="clubliga1")
     */
    public function clubLiga1() {
        return $this->render('club_liga/clubliga1.html.twig');
    }
    
    /**
     * @Route("/clubliga2", name="clubliga2")
     */
    public function clubLiga2() {
        return $this->render('club_liga/clubliga2.html.twig');
    }

    /**
     * @Route("/clubliga/2026", name="clubliga2026")
     */
    public function clubLiga2026()
    {
        return $this->render('club_liga/2025-26.html.twig');
    }

    /**
     * @Route("/clubliga/2025", name="clubliga2025")
     */
    public function clubLiga2025()
    {
        return $this->render('club_liga/2024-25.html.twig');
    }

    /**
     * @Route("/clubliga/2024", name="clubliga2024")
     */
    public function clubLiga2024()
    {
        return $this->render('club_liga/2023-24.html.twig');
    }

    /**
     * @Route("/clubliga/2023", name="clubliga2023")
     */
    public function clubLiga2023()
    {
        return $this->render('club_liga/2022-23.html.twig');
    }

    /**
     * @Route("/timer", name="timer")
     */
    public function shootoutTimer() {
        return $this->render('index/shootouttimer.html.twig');
    }

    /**
     * @Route("/mitgliedschaft", name="membership")
     */
    public function membership()
    {
        return $this->render('index/costs.html.twig');
    }

    /**
     * @Route("/anfahrt", name="map")
     */
    public function map()
    {
        return $this->render('index/map.html.twig');
    }

    /**
     * @Route("/service", name="service")
     */
    public function service()
    {
        return $this->render('index/faq.html.twig');
    }

    /**
     * @Route("/impressum", name="imprint")
     */
    public function imprint()
    {
        return $this->render('index/imprint.html.twig');
    }

    /**
     * @Route("/datenschutz", name="dsgvo")
     */
    public function dsgvo()
    {
        return $this->render('index/dsgvo.html.twig');
    }

    /**
     * @Route("/games", name="games")
     */
    public function games()
    {
        return $this->render('index/games.html.twig');
    }

    /**
     * @Route("/training", name="training")
     */
    public function training()
    {
        return $this->render('index/training.html.twig');
    }

    /**
     * @Route("/live", name="live")
     */
    public function live()
    {
        return $this->render('index/live.html.twig');
    }

    /**
     * @Route("/livestream", name="livestream")
     */
    public function livestream()
    {
        return $this->render('index/livestream.html.twig');
    }

    /**
     * @Route("/teams", name="teams")
     */
    public function teams()
    {
        return $this->render('index/teams.html.twig');
    }

    /**
     * @Route("/teams-2025-26", name="teams-2025-26")
     */
    public function teams2025()
    {
        return $this->render('index/teams_2025-26.html.twig');
    }

    /**
     * @Route("/welcome", name="welcome")
     */
    public function welcome()
    {
        return $this->render('index/welcome.html.twig');
    }

    /**
     * @Route("/breaks_old", name="breaks_old")
     */
    public function breaks()
    {
        return $this->render('index/breaks.html.twig');
    }
}
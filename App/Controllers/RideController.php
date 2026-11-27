<?php

namespace App\Controllers;

use App\Models\Ride;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class RideController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    public function index(Request $request): Response
    {
        $rides = Ride::getAll();

        return $this->html([
            'rides' => $rides
        ]);
    }

    public function filter(Request $request): Response
    {
        if (!$request->isGet()) {
            return $this->json([
                'error' => 'Neplatná požiadavka.'
            ]);
        }

        $departure = trim((string) $request->get('departure'));
        $destination = trim((string) $request->get('destination'));
        $date = trim((string) $request->get('date'));
        $minPrice = $request->get('minPrice');
        $maxPrice = $request->get('maxPrice');

        if ($minPrice !== null && $minPrice !== '' && !is_numeric($minPrice)) {
            return $this->json([
                'error' => 'Minimálna cena nie je platná.'
            ]);
        }

        if ($maxPrice !== null && $maxPrice !== '' && !is_numeric($maxPrice)) {
            return $this->json([
                'error' => 'Maximálna cena nie je platná.'
            ]);
        }

        if ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $this->json([
                'error' => 'Dátum nie je platný.'
            ]);
        }

        $rides = Ride::getAll();
        $results = [];

        foreach ($rides as $ride) {
            $rideDeparture = $ride->getDeparture();
            $rideDestination = $ride->getDestination();
            $rideDate = date('Y-m-d', strtotime($ride->getDepartureTime()));
            $ridePrice = $ride->getPrice();

            if ($departure !== '' && stripos($rideDeparture, $departure) === false) {
                continue;
            }

            if ($destination !== '' && stripos($rideDestination, $destination) === false) {
                continue;
            }

            if ($date !== '' && $rideDate !== $date) {
                continue;
            }

            if ($minPrice !== null && $minPrice !== '' && $ridePrice < (float) $minPrice) {
                continue;
            }

            if ($maxPrice !== null && $maxPrice !== '' && $ridePrice > (float) $maxPrice) {
                continue;
            }

            $results[] = [
                'id' => $ride->getId(),
                'departure' => $rideDeparture,
                'destination' => $rideDestination,
                'departureTime' => $ride->getDepartureTime(),
                'timestamp' => strtotime($ride->getDepartureTime()),
                'price' => $ridePrice,
                'availableSeats' => $ride->getAvailableSeats(),
                'editUrl' => $this->url('ride.edit', ['id' => $ride->getId()]),
                'deleteUrl' => $this->url('ride.delete')
            ];
        }

        return $this->json([
            'rides' => $results
        ]);
    }

    public function add(Request $request): Response
    {
        return $this->html([
            'ride' => null
        ], 'form');
    }

    public function store(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('ride.index'));
        }

        $ride = new Ride();

        $ride->setDeparture($request->post('departure'));
        $ride->setDestination($request->post('destination'));
        $ride->setDepartureTime($request->post('departure_time'));
        $ride->setPrice((float) $request->post('price'));
        $ride->setAvailableSeats((int) $request->post('available_seats'));

        $ride->save();

        return $this->redirect($this->url('ride.index'));
    }

    public function edit(Request $request): Response
    {
        $id = (int) $request->get('id');
        $ride = Ride::getOne($id);

        if ($ride === null) {
            return $this->redirect($this->url('ride.index'));
        }

        return $this->html([
            'ride' => $ride
        ], 'form');
    }

    public function update(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('ride.index'));
        }

        $id = (int) $request->post('id');
        $ride = Ride::getOne($id);

        if ($ride === null) {
            return $this->redirect($this->url('ride.index'));
        }

        $ride->setDeparture($request->post('departure'));
        $ride->setDestination($request->post('destination'));
        $ride->setDepartureTime($request->post('departure_time'));
        $ride->setPrice((float) $request->post('price'));
        $ride->setAvailableSeats((int) $request->post('available_seats'));

        $ride->save();

        return $this->redirect($this->url('ride.index'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('ride.index'));
        }

        $id = (int) $request->post('id');
        $ride = Ride::getOne($id);

        if ($ride !== null) {
            $ride->delete();
        }

        return $this->redirect($this->url('ride.index'));
    }
}

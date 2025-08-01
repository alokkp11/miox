<?php

namespace App\Http\Controllers\Api\Tixstock\Viagogo;

use App\Http\Controllers\Controller;
use App\Models\Tixstock\Viagogo\TixstockViagogoPreListing;
use App\Models\Tixstock\Viagogo\ViagogoListings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ViagogoAutomationController extends Controller
{
    public function getListingsQueue() {
        try  {
            $sections = TixstockViagogoPreListing::with('event:id,EventLink,EventName,event_id,EventDay,EventDate,EventTime,VenueName,VenueCity')
                ->select(
                    "id",
                    "viagogo_event_id",
                    "ticket_type",
                    "split_type",
                    "quantity_available",
                    "quantity_sold",
                    "section",
                    // DB::raw('MAX(section) as tixstock_id'),
                    "face_value_currency",
                    "face_value_amount",
                    "proceed_price_currency",
                    "proceed_price_amount",
                    "max_display_quantity"
                )
                ->where('status','0')
                ->limit(10)->get();
            return response()->json(['success' => true, 'data' => $sections], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function aadListingsQueueResponse(Request $request)
    {
        try {
            DB::beginTransaction();
                    $viagogo_listing = ViagogoListings::create([
                        'viagogo_pre_listing_id' => $request->PreListingId,
                        'ImpressionRatio' => $request->ImpressionRatio,
                        'PercentagePositionListingsColor' => $request->PercentagePositionListingsColor,
                        'ListingPricePositionSpanClass' => $request->ListingPricePositionSpanClass,
                        'ListingPricePosition' => $request->ListingPricePosition,
                        'UnderSellPriceVal' => $request->UnderSellPriceVal,
                        'UnderSellPrice' => $request->UnderSellPrice,
                        'IsListingOffer' => $request->IsListingOffer,
                        'ListingOfferPrice' => $request->ListingOfferPrice,
                        'ListingOfferTransactionId' => $request->ListingOfferTransactionId,
                        'InventoryWarningType' => $request->InventoryWarningType,
                        'ListingComplianceRuleFailuresMessage' => $request->ListingComplianceRuleFailuresMessage,
                        'EventName' => $request->EventName,
                        'EventLink' => $request->EventLink,
                        'EventId' => $request->EventId,
                        'CleanedEventName' => $request->CleanedEventName,
                        'EventDate' => $request->EventDate,
                        'EventDateVal' => $request->EventDateVal,
                        'EventDateTime' => $request->EventDateTime,
                        'VenueName' => $request->VenueName,
                        'VenueCity' => $request->VenueCity,
                        'VenueCountry' => $request->VenueCountry,
                        'Proceeds' => $request->Proceeds,
                        'ProceedsVal' => $request->ProceedsVal,
                        'CurrencyCode' => $request->CurrencyCode,
                        'WebsitePrice' => $request->WebsitePrice,
                        'WebsitePriceVal' => $request->WebsitePriceVal,
                        'Seats' => $request->Seats,
                        'viagogo_listing_Id' => $request->Id,
                        'EventListingsLink' => $request->EventListingsLink,
                        'Section' => $request->Section,
                        'Row' => $request->Row,
                        'Notes' => json_encode($request->Notes),
                        'AvailableTickets' => $request->AvailableTickets,
                        'QuantitySold' => $request->QuantitySold,
                        'TicketType' => $request->TicketType,
                        'TicketTypeContent' => $request->TicketTypeContent,
                        'IsPreUploaded' => $request->IsPreUploaded,
                        'IsPublished' => $request->IsPublished,
                        'LMSStateText' => $request->LMSStateText,
                        'UnconfirmedTransactionCount' => $request->UnconfirmedTransactionCount,
                        'IsUndeliverable' => $request->IsUndeliverable,
                        'CanEditQty' => $request->CanEditQty,
                        'CanEditFaceValue' => $request->CanEditFaceValue,
                        'CanUploadETickets' => $request->CanUploadETickets,
                        'CanUploadProofImage' => $request->CanUploadProofImage,
                        'CanMarkBack' => $request->CanMarkBack,
                        'CanOptInLMS' => $request->CanOptInLMS,
                        'CanOptOutLMS' => $request->CanOptOutLMS,
                        'CanPublish' => $request->CanPublish,
                        'CanUnpublish' => $request->CanUnpublish,
                        'CanPublishOrUnpublish' => $request->CanPublishOrUnpublish,
                        'CanDelete' => $request->CanDelete,
                        'FaceValueVal' => $request->FaceValueVal,
                        'FaceValue' => $request->FaceValue,
                        'IsStale' => $request->IsStale,
                        'CanShipToLms' => $request->CanShipToLms,
                        'ShipmentId' => $request->ShipmentId,
                        'StateId' => $request->StateId,
                        'StateNameLowercase' => $request->StateNameLowercase,
                        'StateTitle' => $request->StateTitle,
                        'ReservationCode' => $request->ReservationCode,
                        'ReservationCodeExpiresDisplay' => $request->ReservationCodeExpiresDisplay,
                    ]);
                    TixstockViagogoPreListing::where('id',$request->PreListingId)->update([
                        'status' => '1',
                    ]);

                    DB::commit();
                    return response()->json(['success' => true,'message' => 'Data Saved Successfully!!', 'viagogo_listing' => $viagogo_listing], 200);
                
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false,'error' => $e->getMessage()], 500);
        }
    }

    public function deleteListingsQueue(){
        try {
            $listing = ViagogoListings::selectRaw('viagogo_listing_Id as listingId')
                ->selectRaw('EventListingsLink as eventLink')->where('is_delete',1)->limit(50)->get();
            return response()->json(['success' => true,'message' => 'Listing to be  deleted fetched Successfully!!','listing'=>$listing], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false,'error' => $e->getMessage()], 500);
        }
    }

    public function deleteListingsQueueResponse(){
        try{
           $listing = ViagogoListings::where('viagogo_listing_id',request('listing_id'))->firstOrFail();
           $listing->update(['is_delete' => '0','deleted_at' => now()]);
           if($listing){
               $pre_listing = TixstockViagogoPreListing::where('id',$listing->viagogo_pre_listing_id)->update(['is_delete' => '0','deleted_at' => now()]);
               return response()->json(['success' => true,'message' => 'Listing deleted successfully.','listing'=>$listing], 200);
           }
       }catch(\Exception $e){
           return response()->json(['success' => false,'error' => $e->getMessage()], 500);
       }
       
   }
}

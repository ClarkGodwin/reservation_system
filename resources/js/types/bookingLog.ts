import { BookingStatusEnum } from "./booking";

/*
 * Any modification here has to match the Booking.php model
 */
export type BookingLog = {
    id : number;
    booking_id : number;
    from_status : BookingStatusEnum;
    to_status : BookingStatusEnum;
    actor_id? : number;
    note? : string;
    created_at : string;
    updated_at : string;
}

import { Entity, PrimaryGeneratedColumn, Column, CreateDateColumn } from "typeorm";

@Entity({ name: "orders" })
export class Order {
    @PrimaryGeneratedColumn()
    order_id!: number;

    @Column()
    customer_id!: number;

    @Column({ type: "decimal", precision: 12, scale: 2 })
    total_price!: number;

    @CreateDateColumn({ type: "timestamp" })
    order_date!: Date;
}
